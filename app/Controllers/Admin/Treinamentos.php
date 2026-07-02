<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Treinamentos extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

    public function listar($limit = null)
    {
        isLoggedIn();

        $DBTreinamentos = new \App\Models\TreinamentosModel();

        $treinamentos = $DBTreinamentos->listarDados();

        if( !empty( $treinamentos ) )
        {
            $DBTreinamentosIncricoes = new \App\Models\TreinamentosInscricoesModel();
            $DBProdutosTreinamentos = new \App\Models\ProdutosTreinamentosModel();

            foreach( $treinamentos AS $index=>$treinamento )
            {
                $treinamentos[ $index ]->produtos_relacionados = $DBProdutosTreinamentos->getByTrainingId( $treinamento->tre_id );
                $treinamentos[ $index ]->qtd_inscricoes = $DBTreinamentosIncricoes->getTotalByTrainingId( $treinamento->tre_id );
            }
        }

        $data[ 'treinamentos' ] = $treinamentos;

        return View('admin/treinamentos', $data);
    }

    public function formularioNovo()
    {
        isLoggedIn();

        $DBProdutos = new \App\Models\ProdutosModel();
        $produtos = $DBProdutos->listarSelect();

        $data = [ 'acao'=>'cadastrar', 'db_produtos'=>$produtos ];
        return View( 'admin/treinamentos-form', $data );
    }

    public function formularioEditar( $id )
    {
        isLoggedIn();

        $DBProdutos = new \App\Models\ProdutosModel();
        $produtos = $DBProdutos->listarSelect();

        $DBTreinamentos = new \App\Models\TreinamentosModel();
        $treinamento = $DBTreinamentos->getById( $id );

        if( !empty( $treinamento ) )
        {
            $DBProdutosTreinamentos = new \App\Models\ProdutosTreinamentosModel();
  
            $treinamento->produtos_relacionados = $DBProdutosTreinamentos->getByTrainingId( $treinamento->tre_id );
        }

        $data = [ 'acao'=>'atualizar', 'treinamento'=>$treinamento, 'db_produtos'=>$produtos, 'id'=>$id ];

        return View( 'admin/treinamentos-form', $data );
    }

    public function atualizar()
    {
        $DBTreinamentos = new \App\Models\TreinamentosModel();

        $post = $this->request->getPost();

        $idTreinamento = $post[ 'tre_id' ];

        $ret = [];
        $err = false;

        if( empty( $post[ 'tre_id' ] ) )
        {
            $err[ 'tre_id' ] = 'Campo em branco.';
        }
        if( empty( $post[ 'tre_titulo' ] ) )
        {
            $err[ 'tre_titulo' ] = 'Campo em branco.';
        }
        if( empty( $post[ 'tre_descricao' ] ) )
        {
            $err[ 'tre_descricao' ] = 'Campo em branco.';
        }
        if( $post[ 'tre_tipo' ]!='Aberto' && empty( $post[ 'tre_data' ] ) )
        {
            $err[ 'tre_data' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao carregar informações.', 'infos'=>'', 'errors'=>$err ];
        }
        else
        {
            $save[ 'tre_id' ] = $post[ 'tre_id' ];
            $save[ 'tre_titulo' ] = $post[ 'tre_titulo' ];
            $save[ 'tre_tipo' ] = $post[ 'tre_tipo' ];
            $save[ 'tre_descricao' ] = $post[ 'tre_descricao' ];
            $save[ 'tre_link_youtube' ] = $post[ 'tre_link_youtube' ];
            $save[ 'tre_data' ] = implode( '-', array_reverse( explode( '/', $post[ 'tre_data' ] ) ) );
            $save[ 'tre_duracao_horas' ] = $post[ 'tre_duracao_horas' ];
            $save[ 'tre_ativo' ] = $post[ 'tre_ativo' ];
            $save[ 'tre_horas' ] = $post[ 'tre_hora' ];

            $DBTreinamentos->atualizar( $save );

            addLog( [ 'log_descricao'=>'Treinamento atualizado: id='.$save[ 'tre_id' ].', titulo='.$save[ 'tre_titulo' ] ] );

            $DBProdutosTreinamentos = new \App\Models\ProdutosTreinamentosModel();

            $DBProdutosTreinamentos->deleteByTrainingId( $post[ 'tre_id' ] );
            
            if( !empty( $post[ 'produtos_relacionados' ] ) )
            {
                foreach( $post[ 'produtos_relacionados' ] AS $prodRel )
                {
                    $DBProdutosTreinamentos->save( [ 'rel_id_produto'=>$prodRel, 'rel_id_treinamento'=>$post[ 'tre_id' ] ] );
                }
            }

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }


        $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];

        return $this->response->setJSON( $ret );
    }

    public function cadastrar()
    {
        $DBTreinamentos = new \App\Models\TreinamentosModel();

        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'tre_titulo' ] ) )
        {
            $err[ 'titulo' ] = 'Campo em branco.';
        }
        if( empty( $post[ 'tre_descricao' ] ) )
        {
            $err[ 'descricao' ] = 'Campo em branco.';
        }
        if( $post[ 'tre_tipo' ]!='Aberto' && empty( $post[ 'tre_data' ] ) )
        {
            $err[ 'data' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao carregar informações.', 'infos'=>'', 'errors'=>$err ];
        }
        else
        {
            $save[ 'tre_titulo' ] = $post[ 'tre_titulo' ];
            $save[ 'tre_tipo' ] = $post[ 'tre_tipo' ];
            $save[ 'tre_descricao' ] = $post[ 'tre_descricao' ];
            $save[ 'tre_link_youtube' ] = $post[ 'tre_link_youtube' ];
            $save[ 'tre_data' ] = implode( '-', array_reverse( explode( '/', $post[ 'tre_data' ] ) ) );
            $save[ 'tre_duracao_horas' ] = $post[ 'tre_duracao_horas' ];
            $save[ 'tre_ativo' ] = $post[ 'tre_ativo' ];
            $save[ 'tre_horas' ] = $post[ 'tre_hora' ];

            $DBTreinamentos->save( $save );
            $idTreinamento = $DBTreinamentos->insertID();

            addLog( [ 'log_descricao'=>'Treinamento cadastrado: id='.$idTreinamento.', titulo='.$save[ 'tre_titulo' ] ] );

            if( !empty( $post[ 'produtos_relacionados' ] ) )
            {
                $DBProdutosTreinamentos = new \App\Models\ProdutosTreinamentosModel();

                foreach( $post[ 'produtos_relacionados' ] AS $prodRel )
                {
                    $DBProdutosTreinamentos->save( [ 'rel_id_produto'=>$prodRel, 'rel_id_treinamento'=>$idTreinamento ] );
                }
            }

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function deletar( $id )
    {
        $DBTreinamentos = new \App\Models\TreinamentosModel();
        $DBTreinamentosIncricoes = new \App\Models\TreinamentosInscricoesModel();
        $DBProdutosTreinamentos = new \App\Models\ProdutosTreinamentosModel();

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
            $old = $DBTreinamentos->getById( $id );

            $DBTreinamentosIncricoes->deleteByTrainingId( $id );
            $DBProdutosTreinamentos->deleteByTrainingId( $id );
            $DBTreinamentos->delete( $id );

            addLog( [ 'log_descricao'=>'Treinamento excluído: id='.$id.', titulo='.$old->tre_titulo ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

}
