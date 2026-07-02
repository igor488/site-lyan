<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Linhas extends BaseController {

	public function index() {

		return redirect()->to('/produtos');

	}

	public function linha($slug){

		$linhasModel = new \App\Models\LinhasModel();
        $produtosModel = new \App\Models\ProdutosModel();

		$linhas = null;

        $linha = $linhasModel->getBySlug($slug);
        
		if(count($linha)==0){
			throw PageNotFoundException::forPageNotFound();
        }

        $linha = array_shift($linha);
        
        $produtosDaLinha = $produtosModel->listarDados($linha->linha_id, true);

		if(count($produtosDaLinha)==0){
			throw PageNotFoundException::forPageNotFound();
        }

        $destaques = $produtosModel->listarDestaques();

		return view('site/linhas', ['linhas' => $linhas, 'linha' => $linha, 'produtos' => $produtosDaLinha, 'destaques' => $destaques]);

	}

}