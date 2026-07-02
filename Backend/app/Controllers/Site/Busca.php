<?php

namespace App\Controllers\Site;
use App\Controllers\BaseController;

class Busca extends BaseController {

	public function index() {

		$request = \Config\Services::request();

		$q = $request->getGet('q', FILTER_SANITIZE_STRING);

		$request = trim($q);

		if(strlen($q) == 0){
			return redirect()->to('/');
		}

		return view('site/busca', ['q' => $q]);
	}

}