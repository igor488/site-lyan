<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Admin extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {

        $this->verificaIps();

        $this->request = \Config\Services::request();
        $this->session = \Config\Services::session();

        helper( [ 'logs' ] );
    }

    public static function verificaIps()
    {
        $request = \Config\Services::request();

        $ip = $request->getIPAddress();

        $ipsAutorizados = [
            '201.6.124.197', //Rowa
            '187.93.113.162', //Rowa
            '189.108.45.18', //Rowa
            '38.10.152.72', //Wilson
            '186.204.62.122' //Luis
        ];

        if(ENVIRONMENT === 'development'){
            return;
        }

        if(!in_array($ip, $ipsAutorizados)){
            header( 'Location: ' . base_url( '/' ) );
            die;
        }
    }

	public function login()
    {
        $user = $this->session->get( 'user' );

        if( !empty( $user ) )
        {
            addLog( [ 'log_descricao'=>'Usuário retornou ao sistema' ] );

            return redirect()->to( base_url( '/admin/dashboard' ) );
        }
        else
        {
            return View( 'admin/login' );
        }
	}

	public function auth()
    {
        $post  = $this->request->getPost();
        $user = $post[ 'login' ];
        $pass = $post[ 'password' ];

        $err   = null;

        if( empty( $user ) )
        {
            $err[ 'login' ] = 'Campo em branco.';
        }

        if( empty( $pass ) )
        {
            $err[ 'password' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao efetuar login.', 'errors'=>$err ];
        }
        else
        {
            $users = new \App\Models\UsuariosModel();

            $login = $users->checkLogin( $user, $pass );

            if( empty( $login ) )
            {
                $ret = [ 'status'=>false, 'message'=>'Usuário e/ou senha inválidos.', 'errors'=>'' ];
            }
            else
            {
                $this->session->set( [ 'user'=>[ 'id'=>$login->usu_id, 'name'=>$login->usu_nome, 'login'=>$login->usu_login ] ] );

                addLog( [ 'log_descricao'=>'Usuário acessou o sistema' ] );

                $ret = [ 'status'=>true, 'message'=>'Login com sucesso.', 'errors'=>'' ];
            }
        }

        return $this->response->setJSON( $ret );
	}

	public function logout()
    {
        addLog( [ 'log_descricao'=>'Usuário saiu do sistema' ] );

        $this->session->destroy();
        return redirect()->to( base_url( '/admin' ) );
	}

}