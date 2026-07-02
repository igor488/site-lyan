<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
	}

	public function index()
	{
        isLoggedIn();

        $DBLinhas = new \App\Models\LinhasModel();
        $DBProdutos = new \App\Models\ProdutosModel();
        $DBTreinamentos = new \App\Models\TreinamentosModel();
        $DBDimensionamentos = new \App\Models\DimensionamentosModel();
        $DBLogApp = new \App\Models\LogsAppModel();
        $DBNovidades = new \App\Models\NovidadesModel();
        $LogDownloadModel = new \App\Models\LogDownloadModel();
        $DBRepresentantes = new \App\Models\RepresentantesModel();

        $linhas           = $DBLinhas->getTotal();
        $produtos         = $DBProdutos->getTotal();
        $treinamentos     = $DBTreinamentos->getTotal();
        $dimensionamentos = $DBDimensionamentos->getTotal();
        $atividades_app   = $DBLogApp->getTotalAtividades();
        $novidades        = $DBNovidades->getTotal();
        $downloads        = $LogDownloadModel->getTotal();
        $vendedores       = $DBRepresentantes->getTotalSellers();
        $assistencias     = $DBRepresentantes->getTotalAssistance();

        $data = [
            'linhas' => $this->_numberFormat($linhas),
            'produtos' => $this->_numberFormat($produtos),
            'treinamentos' => $this->_numberFormat($treinamentos),
            'dimensionamentos' => $this->_numberFormat($dimensionamentos),
            'atividades_app'  => $this->_numberFormat( $atividades_app),
            'novidades' => $this->_numberFormat($novidades),
            'downloads' => $this->_numberFormat($downloads),
            'vendedores' => $this->_numberFormat($vendedores),
            'assistencias' => $this->_numberFormat($assistencias)
        ];

		return View( 'admin/dashboard', $data );
	}

    private function _numberFormat($number){
        return number_format($number, 0, ',', '.');
    }

}