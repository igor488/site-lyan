<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produtos extends BaseController {

	public function index() {

		$linhasModel = new \App\Models\LinhasModel();
        $produtosModel = new \App\Models\ProdutosModel();

        $linhas = $linhasModel->listarLinhasSite();
        
        $destaques = $produtosModel->listarDestaques();

		return view('site/produtos', ['linhas' => $linhas, 'destaques' => $destaques]);
		
    }
    
	public function produto($slug) {

        helper('number');

        $produtosModel = new \App\Models\ProdutosModel();

        $produto = $produtosModel->getBySlug($slug);

        if(count($produto)==0){
			throw PageNotFoundException::forPageNotFound();
        }
        
        $produto = array_shift($produto);

        $imagens = $produtosModel->listarImagensProduto($produto->pro_id);

        $downloads = $produtosModel->listarDownloadsDoProduto($produto->pro_id);

        $produtosRelacionados = $produtosModel->listarProdutosRelacionados($produto->pro_id);

        $treinamentos = $produtosModel->listarTreinamentosRelacionados($produto->pro_id);

        $destaques = $produtosModel->listarDestaques();

        $data = [
            'produto' => $produto,
            'imagens' => $imagens,
            'downloads' => $downloads,
            'produtosRelacionados' => $produtosRelacionados,
            'treinamentos' => $treinamentos,
            'destaques' => $destaques
        ];

		return view('site/produtos-exibe', $data);
		
	}

    public function video($slug) {

        $produtosModel = new \App\Models\ProdutosModel();
        
        $produto = $produtosModel->getBySlug($slug);

        if(count($produto)==0){
			throw PageNotFoundException::forPageNotFound();
        }

        $produto = array_shift($produto);
        
        if(empty($produto->pro_link_youtube)){
            return 'Vídeo não disponível.';
        }

        $url_video = str_replace(['https://youtu.be/','https://www.youtube.com/watch?v='],'https://www.youtube.com/embed/',$produto->pro_link_youtube);

        $data = [
            'pro_nome' => $produto->pro_nome,
            'url_video' => $url_video
        ];

        return view('site/produtos-video', $data);

    }

}