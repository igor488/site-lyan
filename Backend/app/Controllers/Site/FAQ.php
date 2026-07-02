<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;

class FAQ extends BaseController {

	public function index() {

		$FAQModel = new \App\Models\FAQModel();

        $data = [
            'faq' => $FAQModel->listar()
        ];

		return view('site/faq', $data);

	}

}