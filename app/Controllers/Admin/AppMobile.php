<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use DateTime;
use Imagick;

class AppMobile extends BaseController {

    public function __construct() {
        $this->request = \Config\Services::request();
        helper(['login']);
    }

    public function index() {

        isLoggedIn();

        try {
            $hash_files = file_get_contents(FCPATH.'/app/hashes.json');
        } catch (\Throwable $th) {
            $hash_files = false;
        }

        $logsAppModel = new \App\Models\LogsAppModel();
        $totalAtividades = $logsAppModel->listarTotalPorAtividade();

        $data = [
            'hashes' => $hash_files != false ? json_decode($hash_files) : null,
            'totalAtividades' => $totalAtividades
        ];

        return View('admin/appmobile', $data);

    }

    public function logs() {

        isLoggedIn();

        $logsAppModel = new \App\Models\LogsAppModel();
        $logs = $logsAppModel->listarDados();
        $OSList = $logsAppModel->listarOSs();
        $totalLogs = $logsAppModel->totalLogs();

        $data = [
            'logs' => $logs,
            'OSList' => $OSList,
            'totalLogs' => $totalLogs
        ];

        return View('admin/appmobile-logs', $data);

    }

    public function info(){

        //Função pública! Não precisa de autenticação

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');

        $request = \Config\Services::request();

        $logsAppModel = new \App\Models\LogsAppModel;

        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        //TODO: FILTER_SANITIZE_STRING dos campos do JSON

        $info = [
            'logapp_tipo' => $data['type'] ?? 'Outro',
            'logapp_json' => ($json == '' or !is_array($data)) ? null : $json,
            'logapp_ip' => $request->getIPAddress(),
            'logapp_navegador' => $request->getUserAgent()->getAgentString()
        ];

        $logsAppModel->save($info);
    }

    public function gerarJsonApp(){

        isLoggedIn();

        ini_set('xdebug.var_display_max_depth', 10);
        ini_set('xdebug.var_display_max_children', 256);
        ini_set('xdebug.var_display_max_data', 1024);

        $file_contatos = FCPATH.'/app/contatos.json';
        $file_produtos = FCPATH.'/app/produtos.json';
        $file_imagens = FCPATH.'/app/imagens.json';
        $file_hashes = FCPATH.'/app/hashes.json';

        helper('number_helper');

        //Contatos
        $contatos = [
            'html' => textoSite(33),
            'app_version' => textoSite(36),
            'dim_vazao_superior' => textoSite(4)
        ];

        //Salva JSON contatos
        file_put_contents($file_contatos, json_encode($contatos));

        //Produtos
        $linhas = [];
        $grupos = [];

        $imagens = [
            'linhas' => [],
            'produtos' => []
        ];

        $linhasModel = new \App\Models\LinhasModel();
        $produtosModel = new \App\Models\ProdutosModel();
        
        $linhasDB = $linhasModel->listarLinhasSite();

        foreach($linhasDB as $linha){

            if($linha->qtd_produtos == 0){
                continue;
            }

            $lista_produtos = [];

            $produtos_da_linha = $produtosModel->listarDados($linha->linha_id, true);

            foreach($produtos_da_linha as $prod){

                $plist = $produtosModel->getBySlug($prod->pro_slug);
                $produto = array_shift($plist);
                $downloads_list = $produtosModel->listarDownloadsDoProduto($produto->pro_id);

                $downloads = [];

                foreach($downloads_list as $down){

                    $ext = '';

                    if(!empty($down->arq_caminho) and strpos($down->arq_caminho, '.') !== false){
                        $f = pathinfo($down->arq_caminho);
                        $ext = strtolower($f['extension']);
                    }

                    $downloads[] = [
                        //'arq_id' => $down->arq_id,
                        //'arq_tipo_arquivo' => $down->arq_tipo_arquivo,
                        //'arq_caminho' => $down->arq_caminho,
                        'nome' => $down->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext,
                        'url' => base_url('/downloads/produtos/'.$down->arq_id.'/'.corrigeNomeArquivo($down->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext)),
                        'tamanho' => number_to_size($down->arq_tamanho_bytes),
                    ];
                }

                //$imagens = $produtosModel->listarImagensProduto($produto->pro_id);
                $imagens['produtos'][sha1($produto->img_caminho)] = FCPATH.'arquivos/produtos/imagens/'.$produto->img_caminho;

                $produtosRelacionados = $produtosModel->listarProdutosRelacionados($prod->pro_id);

                $prod_relacionados = [];

                foreach($produtosRelacionados as $p_rel){
                    $prod_relacionados[] = $p_rel->pro_id;
                }

                $jsonDim = $prod->pro_pressoes_dimensionamento;

                if($jsonDim == '{"pressao_alta": {"max": null, "min": null}, "pressao_media": {"max": null, "min": null}, "pressao_muito_alta": {"max": null, "min": null}}'){
                    $jsonDim = null;
                }

                //$linkVideo = str_replace(['https://youtu.be/','https://www.youtube.com/watch?v='],'https://www.youtube.com/embed/',$produto->pro_link_youtube);
                //$linkVideo = preg_replace('/(&.*)$/i','',$linkVideo);

                $lista_produtos[] = [
                    'pro_id' => $prod->pro_id,
                    'pro_nome' => $produto->pro_nome,
                    'pro_imagem' => sha1($produto->img_caminho),
                    'pro_descricao' => preg_replace('/(\s{2,}|[\n\r\t])/', '', $produto->pro_descricao),
                    'pro_descontinuado' => $produto->pro_descontinuado,
                    'pro_exibe_dimensionamento' => ($produto->pro_exibe_dimensionamento ? true : false),
                    'pro_pressoes_dimensionamento' => json_decode($jsonDim),
                    //'pro_link_youtube' => $linkVideo,
                    'pro_link_youtube' => empty($produto->pro_link_youtube) ? '' : base_url('/produtos/video/'.$prod->pro_slug),
                    'link_whatsapp' => 'https://api.whatsapp.com/send?phone=5511984440312&text='.urlencode('Contato via aplicativo - Quero falar sobre o produto '.$produto->pro_nome),
                    'link_site' => base_url('/produtos/'.$prod->pro_slug),
                    'downloads' => $downloads,
                    'produtos_relacionados' => $prod_relacionados
                    //'img_caminho' => $produto->img_caminho
                ];
            }

            $grupos[$linha->linha_grupo][] = [
                'linha_id' => $linha->linha_id,
                'linha_nome' => $linha->linha_nome,
                'linha_icone' => sha1($linha->linha_icone),
                //'link_site' => base_url('/linhas/'.$linha->linha_slug),
                'qtd_produtos' => $linha->qtd_produtos,
                'produtos' => $lista_produtos
            ];

            $imagens['linhas'][sha1($linha->linha_icone)] = FCPATH.'arquivos/linhas/'.$linha->linha_icone;
        }

        foreach($grupos as $nome_grupo => $grupo){
            $linhas['linhas_grupos'][] = [
                'nome_grupo' => $nome_grupo,
                //'icone' => 
                'linhas' => $grupo
            ];
        }

        //Salva JSON produtos
        file_put_contents($file_produtos, json_encode($linhas));

        //Imagens

        foreach($imagens['linhas'] as $sha1_img => $img){
            list($old_width, $old_height) = getimagesize($img);
            $new_width = $old_width;
            $new_height = $old_height;

            $ext = '';

            if(strpos($img, '.') !== false){
                $f = pathinfo($img);
                $ext = strtolower($f['extension']);
            }

            if($ext == 'jpg' || $ext == 'jpeg'){
                $old_image = imagecreatefromjpeg($img);
            } else if($ext == 'png'){
                $old_image = imagecreatefrompng($img);
            } else {
                $old_width = $new_width = 75;
                $old_height = $new_height = 75;
                $old_image = imagecreatefromstring(base64_decode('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'));
            }

            $new_image = imagecreatetruecolor($new_width, $new_height);
            $white = imagecolorallocate($new_image, 255, 255, 255);
            imagefill($new_image, 0, 0, $white);
            imagecopyresampled($new_image, $old_image, 0, 0, 0, 0, $new_width, $new_height, $old_width, $old_height);
    
            ob_clean();
            ob_start();
            imagejpeg($new_image, null, 79);
            $img_res = ob_get_clean();
            
            imagedestroy($old_image);
            imagedestroy($new_image);

            $imagens['linhas'][$sha1_img] = base64_encode($img_res);
        }

        foreach($imagens['produtos'] as $sha1_img => $img){
            list($old_width, $old_height) = getimagesize($img);
            $new_width = 200;
            $new_height = 200;
            $new_image = imagecreatetruecolor($new_width, $new_height);

            $ext = '';

            if(strpos($img, '.') !== false){
                $f = pathinfo($img);
                $ext = strtolower($f['extension']);
            }

            if($ext == 'jpg' || $ext == 'jpeg'){
                $old_image = imagecreatefromjpeg($img);
            } else if($ext == 'png'){
                $old_image = imagecreatefrompng($img);
            } else {
                $old_width = 200;
                $old_height = 200;
                $old_image = imagecreatefromstring(base64_decode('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'));
            }

            $white = imagecolorallocate($new_image, 255, 255, 255);
            imagefill($new_image, 0, 0, $white);
            imagecopyresampled($new_image, $old_image, 0, 0, 0, 0, $new_width, $new_height, $old_width, $old_height);
    
            ob_clean();
            ob_start();
            imagejpeg($new_image, null, 70);
            $img_res = ob_get_clean();
            
            imagedestroy($old_image);
            imagedestroy($new_image);
            
            $imagens['produtos'][$sha1_img] = base64_encode($img_res);
        }

        //Salva JSON produtos
        file_put_contents($file_imagens, json_encode($imagens));

        //Hashes
        $hashes = [
            'hashes' => [
                'contatos' => sha1_file($file_contatos),
                'produtos' => sha1_file($file_produtos),
                'imagens' => sha1_file($file_imagens),
            ],
            'last_update' => (new DateTime('UTC'))->format('Y-m-d\TH:i:s.v\Z')
        ];

        file_put_contents($file_hashes, json_encode($hashes));

        //Retorno
        echo json_encode([
            'status' => true,
            'message' => 'msg',
            'hashes_file' => json_decode(file_get_contents($file_hashes))
        ]);

    }

}