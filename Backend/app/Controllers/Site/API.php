<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use DateTime;

class API extends BaseController {

    private string $apiToken = 'vFqhA6DpX5eY2uy5uHzTZHjG6WtVw77MK2vmiaVDqYATE2sJ73sx1UrkBlokfMjg';
	private bool $auth = false;

    public function __construct() {

		$this->_setCorsHeaders();

		$request = \Config\Services::request();

		$authHeader = $request->getHeader('Authorization');
		
		if(!$authHeader){
			return;
		}

		$authHeaderValue = $authHeader->getValue() ?? '';

        $token = trim($authHeaderValue);

		if(strlen($token) > 0 and stripos($token, 'Bearer ') === 0) {
            $token = trim(substr($token, 7));
        }

        if($token==$this->apiToken) {
            $this->auth = true;
        }

    }

    public function index(){
        return $this->response->setStatusCode(404)->setJSON([
					'status' => false,
					'message' => 'Página não encontrada'
				]);
    }

	public function options($path = null){
		$this->_setCorsHeaders();
		return $this->response->setStatusCode(200)->setJSON([
			'status' => true,
			'message' => 'OK'
		]);
	}

	private function _setCorsHeaders(){
		$request = \Config\Services::request();
		$origin = trim($request->getHeaderLine('Origin'));
		$allowedOrigins = [
			'http://localhost:5173',
			'http://localhost:5174',
			'http://127.0.0.1:5173',
			'http://127.0.0.1:5174',
			'http://localhost:3000',
			'http://127.0.0.1:3000',
		];

		if($origin !== '' && (in_array($origin, $allowedOrigins, true) || preg_match('/^https?:\/\/(localhost|127\.0\.0\.1)(:\d+)?$/', $origin))){
			$this->response->setHeader('Access-Control-Allow-Origin', $origin);
		} else {
			$this->response->setHeader('Access-Control-Allow-Origin', '*');
		}

		$this->response->setHeader('Access-Control-Allow-Methods', 'GET, OPTIONS');
		$this->response->setHeader('Access-Control-Allow-Headers', 'Authorization, Content-Type, X-Requested-With');
		$this->response->setHeader('Access-Control-Max-Age', '600');
		$this->response->setHeader('Vary', 'Origin');
	}

	private function _erroAuth(){
		return $this->response->setStatusCode(403)->setJSON([
					'status' => false,
					'message' => 'Acesso não autorizado'
				]);
	}

	private function _erro($message = 'Erro', $statusCode = 400){ //400 Bad Request
		return $this->response->setStatusCode($statusCode)->setJSON([
					'status' => false,
					'message' => $message
				]);
	}

    public function health(){
        return $this->response->setJSON([
            'status' => true,
			'datetime' => (new DateTime())->format('Y-m-d\TH:i:s\Z')
        ]);
    }

	public function home(){

		if(!$this->auth) return $this->_erroAuth(); //Auth

        $produtosModel = new \App\Models\ProdutosModel();
		$produtos = $produtosModel->listarDados(null, true);

		foreach($produtos as $produto){
			$produto->pro_imagem = !empty($produto->img_caminho)
				? base_url('/arquivos/produtos/imagens/'.$produto->img_caminho)
				: '';

			$descricao = trim(strip_tags($produto->pro_descricao ?? ''));
			if(strlen($descricao) > 160){
				$descricao = substr($descricao, 0, 157) . '...';
			}
			$produto->pro_descricao_resumida = $descricao;
			$produto->pro_destaque = ($produto->pro_destaque == '1');
			$produto->pro_descontinuado = ($produto->pro_descontinuado == '1');
			$produto->api_ver_produto = base_url('/api/v1/produtos/'.$produto->pro_slug);

			unset($produto->img_caminho);
			unset($produto->pro_descricao);
			unset($produto->pro_pressoes_dimensionamento);
			unset($produto->pro_ativo);
			unset($produto->pro_exibe_dimensionamento);
			unset($produto->pro_data_criacao);
			unset($produto->pro_data_ultima_alteracao);
			unset($produto->pro_ordem);
		}

        $data = [
            'total_produtos' => count($produtos),
            'produtos' => $produtos,
        ];

		//Return
        return $this->response->setJSON([
            'status' => true,
			'data' => $data
        ]);

    }

	public function linhas(){

		if(!$this->auth) return $this->_erroAuth(); //Auth

		$linhasModel = new \App\Models\LinhasModel();
		$linhasDB = $linhasModel->listarLinhasSite();

		$linhasReturn = [];

		foreach($linhasDB as $key => $linha){
			if($linha->qtd_produtos == 0){
				continue;
			}
			
			$linha->linha_icone = base_url('/arquivos/linhas/'.$linha->linha_icone);
			$linha->linha_qtd_produtos = (int)$linha->qtd_produtos;
			$linha->api_lista_produtos = base_url('/api/v1/linhas/'.$linha->linha_slug.'/produtos');
			unset($linha->linha_id);
			unset($linha->linha_slug);
			unset($linha->qtd_produtos);

			$linhasReturn[] = $linha;
		}

		$data = [
			'total_linhas' => count($linhasReturn),
			'linhas' => $linhasReturn
		];

		//Return
        return $this->response->setJSON([
            'status' => true,
			'data' => $data
        ]);

    }

	public function linhas_produtos($linha_slug = ''){

		if(!$this->auth) return $this->_erroAuth(); //Auth

		$linha_slug = strtolower(trim($linha_slug));

		if(empty($linha_slug) or strlen($linha_slug) <= 3){
			return $this->_erro('Slug incorreto'); //Erro
		}

		$linhasModel = new \App\Models\LinhasModel();
		$linhaArray = $linhasModel->getBySlug($linha_slug);

		if(!$linhaArray or !is_array($linhaArray) or count($linhaArray) == 0){
			return $this->_erro('Linha não encontrada'); //Erro
		}

		$linha = $linhasModel->getById($linhaArray[0]->linha_id);

		$produtosModel = new \App\Models\ProdutosModel();
		$produtos = $produtosModel->listarDados($linha->linha_id, true);

		$totalProdutos = count($produtos);

		if($totalProdutos == 0){
			return $this->_erro('A linha não possui produtos', 204); //204 No Content
		}

		$linha = (object)[
			'linha_nome' => $linha->linha_nome,
			'linha_icone' => base_url('/arquivos/linhas/'.$linha->linha_icone),
			'linha_grupo' => $linha->linha_grupo,
			'linha_meta_title' => $linha->linha_meta_title,
			//'api_lista_produtos' => base_url('/api/v1/linhas/'.$linha->linha_slug.'/produtos')
		];

		foreach($produtos as $produto){
		 	$produto->pro_imagem = base_url('/arquivos/produtos/imagens/'.$produto->img_caminho);

			$produto->pro_destaque = ($produto->pro_destaque == '1');
			$produto->pro_descontinuado = ($produto->pro_descontinuado == '1');
			$produto->api_ver_produto = base_url('/api/v1/produtos/'.$produto->pro_slug);
			
			unset($produto->pro_id);
			unset($produto->pro_slug);
			unset($produto->linha_nome);
			unset($produto->pro_ordem);
			unset($produto->pro_pressoes_dimensionamento);
			unset($produto->pro_ativo);
			unset($produto->pro_exibe_dimensionamento);
			unset($produto->pro_data_criacao);
			unset($produto->pro_data_ultima_alteracao);
			unset($produto->img_caminho);
		}

		$data = [
			'linha' => $linha,
			'total_produtos' => $totalProdutos,
			'produtos' => $produtos
		];

		//Return
        return $this->response->setJSON([
            'status' => true,
			'data' => $data
        ]);

    }

	public function produto($produto_slug = ''){

		if(!$this->auth) return $this->_erroAuth(); //Auth

		helper('number');

		$produto_slug = strtolower(trim($produto_slug));

		if(empty($produto_slug) or strlen($produto_slug) <= 3){
			return $this->_erro('Slug incorreto'); //Erro
		}

		$produtosModel = new \App\Models\ProdutosModel();
		$produto = $produtosModel->getBySlug($produto_slug);

		if(!$produto or !is_array($produto) or count($produto) == 0){
			return $this->_erro('Produto não encontrado'); //Erro
		}

		$produto = array_shift($produto);

		$produto->pro_descontinuado = ($produto->pro_descontinuado == '1');

		$produto->pro_imagem = base_url('/arquivos/produtos/imagens/'.$produto->img_caminho);
		$produto->pro_link_whatsapp = 'https://api.whatsapp.com/send?phone=5511984440312&text='.urlencode('Contato via aplicativo - Quero falar sobre o produto '.$produto->pro_nome);
		//$produto->api_ver_produto = base_url('/api/v1/produtos/'.$produto_slug);
	
		$linhasModel = new \App\Models\LinhasModel();
		$linha = $linhasModel->getById($produto->linha_id);

		$linha->linha_icone = base_url('/arquivos/linhas/'.$linha->linha_icone);
		$linha->api_lista_produtos_linha = base_url('/api/v1/linhas/'.$linha->linha_slug.'/produtos');

		$arquivosDown = $produtosModel->listarDownloadsDoProduto($produto->pro_id);

		$downloads = [];

		foreach($arquivosDown as $down){
			$ext = '';

			if(!empty($down->arq_caminho) and strpos($down->arq_caminho, '.') !== false){
				$f = pathinfo($down->arq_caminho);
				$ext = strtolower($f['extension']);
			}

			$downloads[] = [
				'nome' => $down->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext,
				'ext' => $ext,
				'url' => base_url('/downloads/produtos/'.$down->arq_id.'/'.corrigeNomeArquivo($down->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext)),
				'tamanho' => [
					'bytes' => (float)($down->arq_tamanho_bytes),
					'txt' => number_to_size($down->arq_tamanho_bytes)
				]
			];
		}

		$produto->downloads = $downloads;

		$relacionados = $produtosModel->listarProdutosRelacionados($produto->pro_id);

		$produto->pro_produtos_relacionados = $relacionados;

		foreach($relacionados as $rel){
			$rel->pro_imagem = base_url('/arquivos/produtos/imagens/'.$rel->img_caminho);
			$rel->api_ver_produto = base_url('/api/v1/produtos/'.$rel->pro_slug);
			unset($rel->pro_id);
			unset($rel->pro_slug);
			unset($rel->img_caminho);
		}

		unset($produto->pro_id);
		unset($produto->pro_exibe_dimensionamento);
		unset($produto->linha_nome);
		unset($produto->linha_slug);
		unset($produto->linha_id);
		unset($produto->img_caminho);

		unset($linha->linha_id);
		unset($linha->linha_slug);
		unset($linha->linha_ordem);

		$data = [
			'linha' => $linha,
			'produto' => $produto
		];

		//Return
        return $this->response->setJSON([
            'status' => true,
			'data' => $data
        ]);

    }

	public function faq(){

		if(!$this->auth) return $this->_erroAuth(); //Auth

		$FAQModel = new \App\Models\FAQModel();

		$listaFAQ = $FAQModel->listar();
		$total = ($listaFAQ ? count($listaFAQ) : 0);

		$listaFAQ_API = array_map(function($f) {
			return [
                'faq_titulo' => $f->faq_titulo,
                'faq_texto' => $f->faq_texto,
			];
		}, $listaFAQ);

		$data = [
			'total_faq' => $total,
			'faq' => $listaFAQ_API
		];

		//Return
        return $this->response->setJSON([
            'status' => true,
			'data' => $data
        ]);

    }
	
}