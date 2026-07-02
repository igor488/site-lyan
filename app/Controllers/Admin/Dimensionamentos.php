<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class Dimensionamentos extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

	public function listar()
    {
        isLoggedIn();

		$dimensionamentos = new \App\Models\DimensionamentosModel();
		$data[ 'dimensionamentos' ] = $dimensionamentos->listarDados();

		return View('admin/dimensionamentos', $data);
	}

	public function infos( $id )
    {
		$dimensionamentos = new \App\Models\DimensionamentosModel();
		$dados = $dimensionamentos->getById( $id );

        $dados->cdim_data = date( 'd/m/Y - H:i:s', strtotime( $dados->cdim_data ) );

        if( empty( $dados ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Informações não encontradas.', 'dimensionamentos'=>'' ];
        }
        else
        {
            // $dados->cdim_infos = json_decode( $dados->cdim_infos );
            $ret = [ 'status'=>true, 'message'=>'Informações encontradas.', 'dimensionamentos'=>$dados ];
        }

        return $this->response->setJSON( $ret );
	}

    public function deletar( $id )
    {
        isLoggedIn();
        
        if(empty($id)){
            return $this->response->setJSON(['status' => false, 'message' => 'Erro ao excluir registro.']);
        }
        
        $dimensionamentosModel = new \App\Models\DimensionamentosModel();
        $excluir = $dimensionamentosModel->delete($id);

        if(!$excluir){
            $ret = [ 'status' => false, 'message' => 'Erro ao excluir registro' ];
        } else {
            addLog( [ 'log_descricao'=>'Dimensionamento excluído: id='.$id ] );
            $ret = [ 'status' => true, 'message' => 'Registro excluídos com sucesso' ];
        }

        return $this->response->setJSON($ret);
    }

	public function exportar()
    {
        isLoggedIn();

		$dimensionamentos = new \App\Models\DimensionamentosModel();
		$lista = $dimensionamentos->listarDados();
        
        $array = array([
            'Id',
            'Nome',
            'E-mail',
            'Telefone',
            'Origem',
            'Data',

            utf8_decode('Vazão inicial (L/h)'),
            utf8_decode('Vazão total (L/h)'),

            utf8_decode('Banheiro com lavatório (lavabo)'),
            utf8_decode('Banheiro (com chuveiro)'),
            utf8_decode('Banheiro com ducha panelão'),
            utf8_decode('Torneira de cozinha'),
            utf8_decode('Máquina de Lavar Louça'),
            utf8_decode('Máquina de Lavar Roupa'),

            'Total de produtos listados',

            utf8_decode('Produtos - Pressão Média'),
            utf8_decode('Produtos - Pressão Alta'),
            utf8_decode('Produtos - Pressão Muito Alta'),

            'Ip',
            'Navegador'
        ]);

        foreach($lista as $item){

            $jsonInfos = json_decode($item->cdim_infos, true);

            $vazaoInicial = $vazaoTotal = '';

            if(isset($jsonInfos['vazaoTotal'])){
                $vazao = explode('|', str_replace('L/h','',$jsonInfos['vazaoTotal']));
                $vazaoInicial = trim($vazao[1]);
                $vazaoTotal = trim($vazao[0]);
            }

            $produtosPressaoMedia = $produtosPressaoAlta = $produtosPressaoMuitoAlta = [];

            if(isset($jsonInfos['resultado']['pressaoMedia'])){
                foreach($jsonInfos['resultado']['pressaoMedia']['produtos'] as $produto){
                    $produtosPressaoMedia[] = utf8_decode($produto['produto']);
                }
            }

            if(isset($jsonInfos['resultado']['pressaoAlta'])){
                foreach($jsonInfos['resultado']['pressaoAlta']['produtos'] as $produto){
                    $produtosPressaoAlta[] = utf8_decode($produto['produto']);
                }
            }

            if(isset($jsonInfos['resultado']['pressaoMuitoAlta'])){
                foreach($jsonInfos['resultado']['pressaoMuitoAlta']['produtos'] as $produto){
                    $produtosPressaoMuitoAlta[] = utf8_decode($produto['produto']);
                }
            }

            $array[] = array(
                $item->cdim_id,
                utf8_decode($item->cdim_nome),
                utf8_decode($item->cdim_email),
                empty(trim($item->cdim_telefone)) ? '' : 'tel: '.trim($item->cdim_telefone),
                utf8_decode($item->cdim_origem),
                $item->cdim_data,

                $vazaoInicial,
                $vazaoTotal,

                $jsonInfos['quantidades']['banheiro_lavabo'] ?? '',
                $jsonInfos['quantidades']['banheiro_chuveiro'] ?? '',
                $jsonInfos['quantidades']['banheiro_ducha_panelao'] ?? '',
                $jsonInfos['quantidades']['torneira_cozinha'] ?? '',
                $jsonInfos['quantidades']['maquina_lava_louca'] ?? '',
                $jsonInfos['quantidades']['maquina_lavar_roupa'] ?? '',

                $jsonInfos['totalProdutos'] ?? '',

                implode(', ', $produtosPressaoMedia),
                implode(', ', $produtosPressaoAlta),
                implode(', ', $produtosPressaoMuitoAlta),

                $item->cdim_ip,
                utf8_decode($item->cdim_navegador)
            );
        }
        
        $this->array_to_csv_download($array);

        if($_SERVER['CI_ENVIRONMENT'] == 'development'){
            exit;
        }
	}

    function array_to_csv_download($array) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="Dimensionamentos Online Rowa - '.date('Y-m-d H-i-s').'.csv";');
        header('Pragma: no-cache');
        header('Expires: 0');

        $f = fopen('php://output', 'wb');
    
        foreach ($array as $line) {
            fputcsv($f, $line, ';');
        }

        fclose($f);
    }

}