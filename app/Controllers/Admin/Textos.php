<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Textos extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

    public function listar()
    {
        isLoggedIn();

		$dados = new \App\Models\TextosModel();
		$data[ 'textos' ] = $dados->listarDados();

        foreach( $data[ 'textos' ] AS $index=>$texto )
        {
            $data[ 'textos' ][ $index ]->txt_data_ultima_alteracao =  date( 'd/m/Y - H:i:s', strtotime( $data[ 'textos' ][ $index ]->txt_data_ultima_alteracao ) );
        }

		return View( 'admin/textos', $data );
    }

    public function getDados( $id )
    {
		$dados = new \App\Models\TextosModel();
        $form = $dados->getById( $id );

        $ret = [];
        $err = false;

        if( empty( $id ) )
        {
            $err[ 'id' ] = 'ID não encontrado.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao carregar informações.', 'infos'=>'', 'errors'=>$err ];
        }
        else
        {
            $infos = $dados->getById( $id );

            if( empty( $infos ) )
            {
                $ret = [ 'status'=>true, 'message'=>'Dados não encontrado.', 'infos'=>'', 'errors'=>'' ];
            }
            else
            {
                $ret = [ 'status'=>true, 'message'=>'Dados encontrados', 'infos'=>$infos, 'errors'=>'' ];
            }
        }

        return $this->response->setJSON( $ret );
    }

    public function atualizar()
    {
        $textos = new \App\Models\TextosModel();

        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'txt_id' ] ) )
        {
            $err[ 'txt_id' ] = 'ID não encontrado.';
        }

        if( empty( $post[ 'txt_valor' ] ) )
        {
            $err[ 'txt_valor' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>$err ];
        }
        else
        {
            $save[ 'txt_valor' ] = $post[ 'txt_valor' ];

            $upd = $textos->update( $post[ 'txt_id' ], $save );

            $ret = [ 'status'=>true, 'message'=>'Dados alterados com sucesso', 'errors'=>$upd ];
        }

        return $this->response->setJSON( $ret );

    }

}
