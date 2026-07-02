<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Linhas extends BaseController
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

		$linhas = new \App\Models\LinhasModel();
		$data[ 'linhas' ] = $linhas->listarDados();

		return View( 'admin/linhas', $data );
	}

	public function formularioNova()
    {
        isLoggedIn();

		return View( 'admin/linhas-form', [ 'acao'=>'cadastrar' ] );
	}

	public function formularioEditar( $id )
    {
        isLoggedIn();

		$linhas = new \App\Models\LinhasModel();
        $form = $linhas->getById( $id );

		return View( 'admin/linhas-form', [ 'acao'=>'atualizar', 'form'=>$form, 'id'=>$id ] );
	}

	public function cadastrar()
    {
        isLoggedIn();

        $linhas = new \App\Models\LinhasModel();

        $post = $this->request->getPost();

        $ret = [];

        if( empty( $post[ 'nome_linha' ] ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>[ 'nome_linha'=>'Campo em branco.' ] ];
        }
        else
        {
            $icone = $this->request->getFile( 'icone_linha' );

            $save[ 'linha_nome' ] = $post[ 'nome_linha' ];
            $save[ 'linha_slug' ] = $post[ 'slug_linha' ];
            $save[ 'linha_grupo' ] = $post[ 'linha_grupo' ];
            $save[ 'linha_ordem' ] = $post[ 'linha_ordem' ];
            $save[ 'linha_meta_title' ] = trim($post[ 'linha_meta_title' ]);

            if( !empty( $icone ) && $icone->isValid() )
            {
                list( $width, $height ) = getimagesize( $icone->getTempName() );

                if( $height != '74' && $height != '75' && $height != '76' )
                {
                    $ret = [ 'status'=>false, 'message'=>'A altura da imagem enviada é inválida. A imagem de ter exatamente 75px de altura.', 'errors'=>[ 'icone_linha'=>'Dimensões inválidas.' ] ];
                }
                else
                {
                    $iconeNome = $icone->getRandomName();
                    $icone->move( FCPATH.'arquivos/linhas', $iconeNome );

                    $save[ 'linha_icone' ] = $iconeNome;

                    $linhas->save( $save );
                    $idLinha = $linhas->insertID();
        
                    addLog( [ 'log_descricao'=>'Linha cadastrada: id='.$idLinha.', nome='.$save[ 'linha_nome' ] ] );
        
                    $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
                }
            }
            else
            {
                $ret = [ 'status'=>false, 'message'=>'O arquivo enviado é inválido.', 'errors'=>[ 'icone_linha'=>'Arquivo inválido.' ] ];
            }
        }

        return $this->response->setJSON( $ret );
	}

	public function atualizar()
    {
        $linhas = new \App\Models\LinhasModel();

        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'id' ] ) )
        {
            $err[ 'id' ] = 'ID não encontrado.';
        }

        if( empty( $post[ 'nome_linha' ] ) )
        {
            $err[ 'nome_linha' ] = 'Campo em branco.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>$err ];
        }
        else
        {
            $old = $linhas->getById( $post[ 'id' ] );

            $icone = $this->request->getFile( 'icone_linha' );

            $save[ 'linha_nome' ] = $post[ 'nome_linha' ];
            $save[ 'linha_slug' ] = $post[ 'slug_linha' ];
            $save[ 'linha_grupo' ] = $post[ 'linha_grupo' ];
            $save[ 'linha_ordem' ] = $post[ 'linha_ordem' ];
            $save[ 'linha_meta_title' ] = trim($post[ 'linha_meta_title' ]);

            if( !empty( $icone->getName() ) && $icone->isValid() )
            {
                list( $width, $height ) = getimagesize( $icone->getTempName() );

                if( $height != '74' && $height != '75' && $height != '76' )
                {
                    $ret = [ 'status'=>false, 'message'=>'A altura da imagem enviada é inválida. A imagem de ter exatamente 75px de altura.', 'errors'=>[ 'icone_linha'=>'Dimensões inválidas.' ] ];
                    return $this->response->setJSON( $ret );
                }
                else
                {
                    $iconeNome = $icone->getRandomName();
                    $icone->move( FCPATH.'arquivos/linhas', $iconeNome );

                    if( !empty( $old->linha_icone ) && file_exists( FCPATH.'arquivos/linhas/'.$old->linha_icone ) && is_file( FCPATH.'arquivos/linhas/'.$old->linha_icone ) )
                    {
                        unlink( FCPATH.'arquivos/linhas/'.$old->linha_icone );
                    }

                    $save[ 'linha_icone' ] = $iconeNome;
                }
            }

            $linhas->update( $post[ 'id' ], $save );
            addLog( [ 'log_descricao'=>'Linha atualizada: id='.$post[ 'id' ].', nome='.$save[ 'linha_nome' ] ] );

            $ret = [ 'status'=>true, 'message'=>'Dados alterados com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
	}

    public function deletar( $id )
    {
        $linhas = new \App\Models\LinhasModel();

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
            $old = $linhas->getById( $id );

            if( !empty( $old->linha_icone ) && file_exists( FCPATH.'arquivos/linhas/'.$old->linha_icone ) && is_file( FCPATH.'arquivos/linhas/'.$old->linha_icone ) )
            {
                unlink( FCPATH.'arquivos/linhas/'.$old->linha_icone );
            }

            $linhas->delete( $id );
            addLog( [ 'log_descricao'=>'Linha excluída: id='.$id.', nome='.$old->linha_nome ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function geraSlug()
    {
        $nome = $this->request->getGet( 'name' );
        $id = $this->request->getGet( 'id' );

        $ret = [];

        if( !empty( $nome ) )
        {
            $nome = mb_url_title( $nome, '-', true );
            $DBLinhas = new \App\Models\LinhasModel();

            $check = $DBLinhas->checkSlug( $nome, $id );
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