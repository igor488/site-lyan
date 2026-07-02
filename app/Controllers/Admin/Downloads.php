<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Downloads extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login' ] );
    }

    public function listar()
    {
        isLoggedIn();

		$logDownloadModel = new \App\Models\LogDownloadModel();
        $data['downloads'] = $logDownloadModel->listarDadosView();

        return View('admin/downloads', $data);
    }

}
