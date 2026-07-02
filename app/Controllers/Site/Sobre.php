<?php

namespace App\Controllers\Site;
use App\Controllers\BaseController;

class Sobre extends BaseController {

	public function index() {
		return view('site/sobre');
	}

}