<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Representantes extends BaseController {

    protected $request;

    public function __construct() {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

	public function listar() {
        isLoggedIn();

        $representantes = new \App\Models\RepresentantesModel();
        $listaRepresentantes = $representantes->listarDados();

		$data = ['representantes' => $listaRepresentantes ];

		return View('admin/representantes', $data);
    }

	public function log() {
        isLoggedIn();

        $representantesLogModel = new \App\Models\RepresentantesLogModel();
        $log = $representantesLogModel->listarDados();

		$data = [
            'log' => $log
        ];

		return View('admin/representantes-log', $data);
    }

    public function formularioNovo() {
        isLoggedIn();

        $cidades = new \App\Models\CidadesModel();
        $listaCidades = $cidades->listarDados();

        $data = ['acao' => 'cadastrar', 'db_cidades' => $listaCidades];
        return View('admin/representantes-form', $data);
    }

    public function formularioEditar($id) {
        isLoggedIn();

        $cidades = new \App\Models\CidadesModel();
        $listaCidades = $cidades->listarDados();

        $representantes = new \App\Models\RepresentantesModel();
        $listaRepresentantes = $representantes->getById( $id );

        $listaRepresentantes->arr_contatos = json_decode( $listaRepresentantes->arr_contatos );

        $data = ['acao' => 'atualizar', 'db_cidades' => $listaCidades, 'representante' => $listaRepresentantes];
        return View('admin/representantes-form', $data);
    }

    public function cadastrar() {
        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'arr_nome' ] ) )
        {
            $err[ 'arr_nome' ] = 'Campo em branco';
        }

        if( empty( $post[ 'arr_tipo' ] ) )
        {
            $err[ 'arr_tipo' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_endereco' ] ) )
        {
            $err[ 'arr_endereco' ] = 'Campo em branco.';
        }

        /*
        if( empty( $post[ 'arr_cep' ] ) )
        {
            $err[ 'arr_cep' ] = 'Campo em branco.';
        }
        */

        if( empty( $post[ 'arr_id_cidade' ] ) )
        {
            $err[ 'arr_id_cidade' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_geo_latitude' ] ) )
        {
            $err[ 'arr_geo_latitude' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_geo_longitude' ] ) )
        {
            $err[ 'arr_geo_longitude' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>$err ];
        }
        else
        {
            $save[ 'arr_nome' ]          = $post[ 'arr_nome' ];
            $save[ 'arr_tipo' ]          = $post[ 'arr_tipo' ];
            $save[ 'arr_endereco' ]      = $post[ 'arr_endereco' ];
            $save[ 'arr_cep' ]           = $post[ 'arr_cep' ];
            $save[ 'arr_id_cidade' ]     = $post[ 'arr_id_cidade' ];
            $save[ 'arr_geo_latitude' ]  = $post[ 'arr_geo_latitude' ];
            $save[ 'arr_geo_longitude' ] = $post[ 'arr_geo_longitude' ];

            if( isset( $post[ 'arr_contatos' ] ) && !empty( $post[ 'arr_contatos' ] ) )
            {
                $save[ 'arr_contatos' ] = json_encode( $post[ 'arr_contatos' ] );
            }

            $representantes = new \App\Models\RepresentantesModel();
            $representantes->save( $save );
            $idRepresentante = $representantes->insertID();

            addLog( [ 'log_descricao'=>'Representante cadastrado: id='.$idRepresentante.', nome='.$save[ 'arr_nome' ] ] );

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function atualizar() {
        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'arr_nome' ] ) )
        {
            $err[ 'arr_nome' ] = 'Campo em branco';
        }

        if( empty( $post[ 'arr_tipo' ] ) )
        {
            $err[ 'arr_tipo' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_endereco' ] ) )
        {
            $err[ 'arr_endereco' ] = 'Campo em branco.';
        }

        /*
        if( empty( $post[ 'arr_cep' ] ) )
        {
            $err[ 'arr_cep' ] = 'Campo em branco.';
        }
        */

        if( empty( $post[ 'arr_id_cidade' ] ) )
        {
            $err[ 'arr_id_cidade' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_geo_latitude' ] ) )
        {
            $err[ 'arr_geo_latitude' ] = 'Campo em branco.';
        }

        if( empty( $post[ 'arr_geo_longitude' ] ) )
        {
            $err[ 'arr_geo_longitude' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>$err ];
        }
        else
        {
            $save[ 'arr_nome' ]          = $post[ 'arr_nome' ];
            $save[ 'arr_tipo' ]          = $post[ 'arr_tipo' ];
            $save[ 'arr_endereco' ]      = $post[ 'arr_endereco' ];
            $save[ 'arr_cep' ]           = $post[ 'arr_cep' ];
            $save[ 'arr_id_cidade' ]     = $post[ 'arr_id_cidade' ];
            $save[ 'arr_geo_latitude' ]  = $post[ 'arr_geo_latitude' ];
            $save[ 'arr_geo_longitude' ] = $post[ 'arr_geo_longitude' ];

            if( isset( $post[ 'arr_contatos' ] ) && !empty( $post[ 'arr_contatos' ] ) )
            {
                $save[ 'arr_contatos' ] = json_encode( $post[ 'arr_contatos' ] );
            }

            $representantes = new \App\Models\RepresentantesModel();
            $representantes->update( $post[ 'arr_id' ], $save );

            addLog( [ 'log_descricao'=>'Representante atualizado: id='.$post[ 'arr_id' ].', nome='.$save[ 'arr_nome' ] ] );

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function deletar($id) {
        $representantes = new \App\Models\RepresentantesModel();

        $ret = [];
        $err = false;

        if( empty( $id ) )
        {
            $err[ 'id' ] = 'ID não encontrado.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao excluir dados', 'errors'=>$err ];
        }
        else
        {
            $old = $representantes->getById( $id );
            $representantes->delete( $id );

            addLog( [ 'log_descricao'=>'Representante excluído: id='.$id.', nome='.$old->arr_nome ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }
    
}