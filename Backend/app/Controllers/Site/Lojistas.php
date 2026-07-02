<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Lojistas extends BaseController {

	public function index($type) {

		$request = \Config\Services::request();

		$type = strtolower($type);
		
		if(!in_array($type, ['dimensionamento', 'catalogo', 'produtos'])){
			return $this->_showError('Tipo de plugin inválido');
		}

		$token = $request->getVar('t');

		if(strlen($token) != 32){
			return $this->_showError('Token inválido');
		}

		$lojistasModel = new \App\Models\LojistasModel();
		$lojista = $lojistasModel->findByToken($token);

		if(!$lojista){
			return $this->_showError('Lojista não encontrado');
        }

		//Persmissões
		if($type == 'dimensionamento' and !$lojista->loj_auth_dimensionamento){
			return $this->_showError('Lojista não tem permissão para dimensionamento');
		} else if($type == 'catalogo' and !$lojista->loj_auth_catalogo){
			return $this->_showError('Lojista não tem permissão para catalogo');
		} else if($type == 'produtos' and $lojista->loj_auth_produtos == 0){
			return $this->_showError('Lojista não tem permissão para produtos');
		}

		$referer = $request->getServer('HTTP_REFERER', FILTER_SANITIZE_URL) ?? '';

		if(strlen($referer) != 0 and strpos($referer, 'https://') !== 0){
			return $this->_showError('URL insegura não permitida.');
		}

		$referer2 = str_replace('https://www.', 'https://', $referer);

		//Referer
		$loj_url_len = strlen($lojista->loj_auth_url);
		if($loj_url_len > 0){
			if(
				$lojista->loj_auth_url != substr($referer, 0, $loj_url_len)
				and
				$lojista->loj_auth_url != substr($referer2, 0, $loj_url_len)
			){
				return $this->_showError("Url $referer não autorizada");
			}
		}

		//Dimensionamento
		if($type == 'dimensionamento'){
			return view('site/lojistas-plugins/dimensionamento', [
				$lojista
			]);
		}

		//Catálogo
		if($type == 'catalogo'){
			return view('site/lojistas-plugins/catalogo', [
				$lojista
			]);
		}

		//Produtos
		if($type == 'produtos'){
			return view('site/lojistas-plugins/produtos', [
				$lojista
			]);
		}

		return $this->_showError('', true);

	}

	private function _showError($msg, $force_404 = false){
		if($force_404){
			throw PageNotFoundException::forPageNotFound();
		} else {
			return view('site/lojistas-plugins/erros', [
				'msg' => $msg
			]);
		}
	}

}