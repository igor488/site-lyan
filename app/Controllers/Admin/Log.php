<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Log extends BaseController
{
    public function __construct()
    {
        helper( [ 'login', 'logs' ] );
    }

	public function listar( $limit = null )
    {
        isLoggedIn();

        $logsModel = new \App\Models\LogsModel();

        $data = [ 'log' => $logsModel->listarDados() ];

		return View('admin/log', $data);
    }

}