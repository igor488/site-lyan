<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;

class Erros extends BaseController
{

    public function erro_404() {

        helper('texto_site_helper');
        helper('menu_helper');

        $produtosModel = new \App\Models\ProdutosModel();

        $destaques = $produtosModel->listarDestaques();

        $current_url = htmlspecialchars(current_url(true));
        $current_url = filter_var($current_url, FILTER_SANITIZE_URL);

        //Log
        $request = \Config\Services::request();
        $ip = htmlspecialchars($request->getIPAddress());
        $navegador = htmlspecialchars($request->getUserAgent());

        log_message('error', '[Erro 404] [IP:'.$ip.'] '.$current_url.' ['.$navegador.']');

        echo view('erro_404', ['destaques' => $destaques, 'current_url' => $current_url]);

    }
    
}
