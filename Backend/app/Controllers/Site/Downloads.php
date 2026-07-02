<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Mimes;

class Downloads extends BaseController {

	public function index() {

        helper('number');

        $arquivosModel = new \App\Models\ArquivosModel();
		$produtosModel = new \App\Models\ProdutosModel();
		
		$data = [
			'logotipos' => $arquivosModel->listarDownloads('Logotipos'),
			'videos' => array_merge(
                                $arquivosModel->listarDownloads('Vídeos'),
                                $produtosModel->listarDownloadsVideos()
                            ),
            'catalogos' => array_merge(
                                $arquivosModel->listarDownloads('Catálogos'),
                                $produtosModel->listarDownloads('Catálogo')
                            ),
            'fichasTecnicas' => array_merge(
                                $arquivosModel->listarDownloads('Ficha técnica'),
                                $produtosModel->listarDownloads('Ficha técnica')
                            ),
            'manuais' => array_merge(
                                $arquivosModel->listarDownloads('Manual de instalação'),
                                $produtosModel->listarDownloads('Manual')
                            ),
            'guias' => array_merge(
                                $arquivosModel->listarDownloads('Guia de instalação'),
                                $produtosModel->listarDownloads('Guia')
                            ),
            'campanhas' => $arquivosModel->listarDownloads('Campanhas'),
            'lancamentos' => $arquivosModel->listarDownloads('Lançamentos'),
            'folhetos' => array_merge(
                                $arquivosModel->listarDownloads('Folhetos'),
                                $produtosModel->listarDownloads('Folheto')
                            )
        ];

        foreach($data as $key => $dataArray){
            usort($data[$key], function($a, $b){
                return $a->arq_titulo > $b->arq_titulo;
            });
        }

		return view('site/downloads', $data);

    }

    public function DownloadArquivo($tipoDownload, $id){

        $LogDownloadModel = new \App\Models\LogDownloadModel();

        if($tipoDownload == 'arquivos'){

            $arquivosModel = new \App\Models\ArquivosModel();
            $arquivo = $arquivosModel->getById($id);

            if($arquivo == null){
                throw PageNotFoundException::forPageNotFound();
            }

            $ext = explode('.', $arquivo->arq_caminho_arquivo);
            $ext = end($ext);
            $mime = Mimes::guessTypeFromExtension($ext);
            $nomeArquivo = $arquivo->arq_titulo.'.'.$ext;
            $caminho = FCPATH.'arquivos/downloads/'.$arquivo->arq_caminho_arquivo;

            //Log do download
            $LogDownloadModel->saveLogFile([
                'down_id_produto' => null,
                'down_id_arq_produto' => null,
                'down_id_arquivo' => $id,
                'down_nome_aquivo' => $nomeArquivo
            ]);
            
        } else if($tipoDownload == 'produtos'){
            
            $produtosArquivosModel = new \App\Models\ProdutosArquivosModel();
            $arquivo = $produtosArquivosModel->getByIdDownload($id);

            if($arquivo == null){
                throw PageNotFoundException::forPageNotFound();
            }

            $ext = explode('.', $arquivo->arq_caminho);
            $ext = end($ext);
            $mime = Mimes::guessTypeFromExtension($ext);
            $nomeArquivo = corrigeNomeArquivo($arquivo->arq_tipo_arquivo.' - '.$arquivo->pro_nome.'.'.$ext);
            $caminho = FCPATH.'arquivos/produtos/arquivos/'.$arquivo->arq_caminho;

            //Log do download
            $LogDownloadModel->saveLogFile([
                'down_id_produto' => $arquivo->arq_id_produto,
                'down_id_arq_produto' => $id,
                'down_id_arquivo' => null,
                'down_nome_aquivo' => $nomeArquivo
            ]);

        }

        if(!isset($caminho) or !file_exists($caminho)){
            throw PageNotFoundException::forPageNotFound();
        }

        $this->response->setHeader('Content-Type', $mime);

        header('Content-Disposition: inline; filename="'.$nomeArquivo.'"');
        header('Content-Length: '.filesize($caminho));
        header('Pragma: no-cache');
        header('Expires: 0');

        $handle = fopen($caminho, 'rb');
        
        while(!feof($handle)){
            echo fread($handle, 8192);
        }

        fclose($handle);

        if($_SERVER['CI_ENVIRONMENT'] == 'development'){
            exit;
        }

    }

}