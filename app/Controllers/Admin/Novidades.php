<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Novidades extends BaseController
{
    protected $request;
    protected $session;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        $this->session = \Config\Services::session();
        helper( [ 'login', 'logs' ] );
    }

    public function listar($limit = null)
    {
        isLoggedIn();

		$novidades = new \App\Models\NovidadesModel();
		$data[ 'novidades' ] = $novidades->listarDados();

        return View('admin/novidades', $data);
    }

    public function formularioNova()
    {
        isLoggedIn();

        $data = ['acao' => 'cadastrar'];
        return View('admin/novidades-form', $data);
    }

    public function formularioEditar( $id )
    {
        isLoggedIn();

        $DBNovidades = new \App\Models\NovidadesModel();
        $novidade = $DBNovidades->getById( $id );

        $data = [ 'acao'=>'atualizar', 'id'=>$id, 'novidade'=>$novidade ];

        return View('admin/novidades-form', $data);
    }

    public function cadastrar()
    {
        $DBNovidades = new \App\Models\NovidadesModel();

        $post = $this->request->getPost();
        $user = $this->session->get( 'user' );

        $ret = [];

        if( empty( $post[ 'nov_titulo' ] ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>[ 'nov_titulo'=>'Campo em branco.' ] ];
        }
        else
        {
            $icone = $this->request->getFile( 'nov_imagem_destaque_caminho' );

            $save[ 'nov_id_usuario' ] = $user[ 'id' ];

            $save[ 'nov_titulo' ] = $post[ 'nov_titulo' ];
            $save[ 'nov_slug' ]   = $post[ 'nov_slug' ];
            $save[ 'nov_ativa' ]  = $post[ 'nov_ativa' ];
            $save[ 'nov_texto' ]  = $post[ 'nov_texto' ];

            if( !empty( $icone ) && $icone->isValid() )
            {
                list( $width, $height ) = getimagesize( $icone->getTempName() );

                if( $width!='250' || $height!='250' )
                {
                    $ret = [ 'status'=>false, 'message'=>'As dimensões da imagem enviada é inválida. A imagem de ser exatamente 250x250.', 'errors'=>[ 'nov_imagem_destaque_caminho'=>'Dimensões inválidas.' ] ];
                }
                else
                {
                    $iconeNome = $icone->getRandomName();
                    $icone->move( FCPATH.'arquivos/novidades', $iconeNome );

                    $save[ 'nov_imagem_destaque_caminho' ] = $iconeNome;

                    $DBNovidades->save( $save );
                    $idNovidade = $DBNovidades->insertID();
        
                    addLog( [ 'log_descricao'=>'Novidade cadastrada: id='.$idNovidade.', titulo='.$save[ 'nov_titulo' ] ] );
        
                    $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
                }
            }
            else
            {
                $ret = [ 'status'=>false, 'message'=>'O arquivo enviado é inválido.', 'errors'=>[ 'nov_imagem_destaque_caminho'=>'Arquivo inválido.' ] ];
            }
        }

        return $this->response->setJSON( $ret );
    }

    public function atualizar()
    {
        $DBNovidades = new \App\Models\NovidadesModel();

        $post = $this->request->getPost();

        $id  = $post[ 'novidade_id' ];
        $ret = [];

        if( empty( $post[ 'nov_titulo' ] ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>[ 'nov_titulo'=>'Campo em branco.' ] ];
        }
        else
        {
            $icone = $this->request->getFile( 'nov_imagem_destaque_caminho' );

            $save[ 'nov_id' ]     = $id;
            $save[ 'nov_titulo' ] = $post[ 'nov_titulo' ];
            $save[ 'nov_slug' ]   = $post[ 'nov_slug' ];
            $save[ 'nov_ativa' ]  = $post[ 'nov_ativa' ];
            $save[ 'nov_texto' ]  = $post[ 'nov_texto' ];

            if( !empty( $icone->getName() ) && $icone->isValid() )
            {
                list( $width, $height ) = getimagesize( $icone->getTempName() );

                if( $width!='250' || $height!='250' )
                {
                    $ret = [ 'status'=>false, 'message'=>'As dimensões da imagem enviada é inválida. A imagem de ser exatamente 250x250.', 'errors'=>[ 'nov_imagem_destaque_caminho'=>'Dimensões inválidas.' ] ];
                }
                else
                {
                    $old = $DBNovidades->getById( $id );

                    if( !empty( $old->nov_imagem_destaque_caminho ) && file_exists( FCPATH.'arquivos/novidades/'.$old->nov_imagem_destaque_caminho ) && is_file( FCPATH.'arquivos/novidades/'.$old->nov_imagem_destaque_caminho ) )
                    {
                        unlink( FCPATH.'arquivos/novidades/'.$old->nov_imagem_destaque_caminho );
                    }

                    $iconeNome = $icone->getRandomName();
                    $icone->move( FCPATH.'arquivos/novidades', $iconeNome );

                    $save[ 'nov_imagem_destaque_caminho' ] = $iconeNome;
                }
            }
 
            $DBNovidades->atualizar( $save );
    
            addLog( [ 'log_descricao'=>'Novidade alterada: id='.$id.', titulo='.$save[ 'nov_titulo' ] ] );
    
            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function deletar( $id )
    {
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
            $DBNovidades = new \App\Models\NovidadesModel();
            $novidade = $DBNovidades->getById( $id );

            if( !empty( $novidade->nov_imagem_destaque_caminho ) && file_exists( FCPATH.'arquivos/novidades/'.$novidade->nov_imagem_destaque_caminho ) && is_file( FCPATH.'arquivos/novidades/'.$novidade->nov_imagem_destaque_caminho ) )
            {
                unlink( FCPATH.'arquivos/novidades/'.$novidade->nov_imagem_destaque_caminho );
            }

            $DBNovidades->delete( $id );

            addLog( [ 'log_descricao'=>'Novidade excluída: id='.$id.', titulo='.$novidade->nov_titulo ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function geraSlug()
    {
        $id   = $this->request->getGet( 'id' );
        $nome = $this->request->getGet( 'name' );

        $ret = [];

        if( !empty( $nome ) )
        {
            $nome = mb_url_title( $nome, '-', true );
            $DBNovidades = new \App\Models\NovidadesModel();

            $check = $DBNovidades->checkSlug( $nome, $id );
            $qtyFound = count( $check );

            if( $qtyFound>0 )
            {
                $nome = $nome.'-'.( $qtyFound+1 );
            }

            $ret = [ 'status'=>true, 'message'=>$nome, 'errors'=>'' ];
        }
        else
        {
            $ret = [ 'status'=>false, 'message'=>'', 'errors'=>'Nome inválido.' ];
        }

        return $this->response->setJSON( $ret );
    }

}
