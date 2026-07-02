<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Arquivos extends BaseController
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

        helper('number_helper');

		$DBArquivos = new \App\Models\ArquivosModel();
		$data[ 'arquivos' ] = $DBArquivos->listarDados();

        return View('admin/arquivos', $data);
    }

    public function formularioNovo()
    {
        isLoggedIn();

        $DBArquivos = new \App\Models\ArquivosModel();
        $db_agrupamentos = $DBArquivos->getGroupings();

        $data = ['acao' => 'cadastrar', 'db_agrupamentos' => $db_agrupamentos];
        return View('admin/arquivos-form', $data);
    }

    public function formularioEditar( $id )
    {
        isLoggedIn();

        helper( 'number_helper' );

        $DBArquivos = new \App\Models\ArquivosModel();
        $db_agrupamentos = $DBArquivos->getGroupings();

        $arquivo = $DBArquivos->getById( $id );

        $data = [ 'acao'=>'atualizar', 'arquivo'=>$arquivo, 'db_agrupamentos'=>$db_agrupamentos, 'id'=>$id ];

        return View('admin/arquivos-form', $data);
    }

    public function atualizar()
    {
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBArquivos = new \App\Models\ArquivosModel();
        $post = $this->request->getPost();

        $save[ 'arq_id' ] = $post[ 'arq_id' ];
        $save[ 'arq_titulo' ] = $post[ 'arq_titulo' ];
        //$save[ 'arq_agrupamento' ] = $post[ 'arq_agrupamento' ];
        $save[ 'arq_link_youtube' ] = $post[ 'arq_link_youtube' ];

        if( isset( $post[ 'arq_categoria' ] ) )
        {
            $save[ 'arq_categoria' ] = $post[ 'arq_categoria' ];
        }

        $arquivo = $this->request->getFile( 'arq_arquivo' );
        
        if( !empty( $arquivo ) && $arquivo->isValid() )
        {
            $old = $DBArquivos->getById( $post[ 'arq_id' ] );
            if( !empty( $old->arq_caminho_arquivo ) && file_exists( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo ) && is_file( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo ) )
            {
                unlink( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo );
            }
            if( !empty( $old->arq_caminho_arquivo ) && file_exists( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo ) && is_file( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo ) )
            {
                unlink( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo );
            }

            $ext = $arquivo->guessExtension();
            $save[ 'arq_img_dimensoes' ] = NULL;

            $arquivoNome = $arquivo->getRandomName();

            if( $ext=='jpeg' )
            {
                $file = explode( '.', $arquivoNome );
                $arquivoNome = $file[0].'.jpg';
            }

            $arquivo->move( FCPATH.'arquivos/downloads', $arquivoNome );
            
            $save[ 'arq_caminho_arquivo' ] = $arquivoNome;
            $save[ 'arq_tamanho_bytes' ] = $arquivo->getSize();

            if( in_array( $ext, [ 'jpg', 'jpeg', 'png', 'gif' ] )  )
            {
                list( $width, $height ) = getimagesize( FCPATH.'arquivos/downloads/'.$arquivoNome );
                $save[ 'arq_img_dimensoes' ] = $width.'x'.$height;

                $image = \Config\Services::image()
                            ->withFile( FCPATH.'arquivos/downloads/'.$arquivoNome )
                            ->flatten(255, 255, 255)
                            ->fit( 250, 150, 'center' )
                            ->save( FCPATH.'arquivos/downloads/thumbs/'.$arquivoNome );
            }
        }

        $DBArquivos->update( $post[ 'arq_id' ], $save );

        addLog( [ 'log_descricao'=>'Arquivo atualizado: id='.$save[ 'arq_id' ].', titulo='.$save[ 'arq_titulo' ] ] );

        $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];

        return $this->response->setJSON( $ret );
    }

    public function cadastrar()
    {
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBArquivos = new \App\Models\ArquivosModel();
        $post = $this->request->getPost();

        $save[ 'arq_titulo' ] = $post[ 'arq_titulo' ];
        $save[ 'arq_categoria' ] = $post[ 'arq_categoria' ];
        //$save[ 'arq_agrupamento' ] = $post[ 'arq_agrupamento' ];
        $save[ 'arq_link_youtube' ] = $post[ 'arq_link_youtube' ];

        $arquivo = $this->request->getFile( 'arq_arquivo' );
        
        if( !empty( $arquivo ) && $arquivo->isValid() )
        {
            $ext = $arquivo->guessExtension();
            $save[ 'arq_img_dimensoes' ] = NULL;

            $arquivoNome = $arquivo->getRandomName();

            if( $ext=='jpeg' )
            {
                $file = explode( '.', $arquivoNome );
                $arquivoNome = $file[0].'.jpg';
            }

            $arquivo->move( FCPATH.'arquivos/downloads', $arquivoNome );

            if( in_array( $ext, [ 'jpg', 'jpeg', 'png', 'gif' ] )  )
            {
                list( $width, $height ) = getimagesize( FCPATH.'arquivos/downloads/'.$arquivoNome );
                $save[ 'arq_img_dimensoes' ] = $width.'x'.$height;

                $image = \Config\Services::image()
                            ->withFile( FCPATH.'arquivos/downloads/'.$arquivoNome )
                            ->fit( 250, 150, 'center' )
                            ->convert( IMAGETYPE_JPEG )
                            ->save( FCPATH.'arquivos/downloads/thumbs/'.$arquivoNome );
            }

            $save[ 'arq_caminho_arquivo' ] = $arquivoNome;
            $save[ 'arq_tamanho_bytes' ] = $arquivo->getSize();
        }

        $DBArquivos->save( $save );
        $idArquivo = $DBArquivos->insertID();

        addLog( [ 'log_descricao'=>'Arquivo cadastrado: id='.$idArquivo.', titulo='.$save[ 'arq_titulo' ] ] );

        $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];

        return $this->response->setJSON( $ret );
    }

    public function deletar( $id )
    {
        $DBArquivos = new \App\Models\ArquivosModel();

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
            $old = $DBArquivos->getById( $id );
            if( !empty( $old->arq_caminho_arquivo ) && file_exists( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo ) && is_file( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo ) )
            {
                unlink( FCPATH.'arquivos/downloads/'.$old->arq_caminho_arquivo );
            }
            if( !empty( $old->arq_caminho_arquivo ) && file_exists( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo ) && is_file( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo ) )
            {
                unlink( FCPATH.'arquivos/downloads/thumbs/'.$old->arq_caminho_arquivo );
            }

            $DBArquivos->delete( $id );
            
            addLog( [ 'log_descricao'=>'Arquivo excluído: id='.$id.', titulo='.$old->arq_titulo ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

}
