<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Banners extends BaseController
{
    protected $request;

    public function __construct()
    {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

    public function listar( $limit=null )
    {
        isLoggedIn();

		$DBBanners = new \App\Models\BannersModel();
        $data[ 'banners' ] = $DBBanners->listarDados();

        return View('admin/banners', $data );
    }

    public function formularioNovo()
    {
        isLoggedIn();

        $data = [ 'acao'=>'cadastrar' ];
        return View( 'admin/banners-form', $data );
    }

    public function formularioEditar( $id )
    {
        isLoggedIn();

		$DBBanners = new \App\Models\BannersModel();
        $banner = $DBBanners->getById( $id );

        $data = [ 'acao'=>'atualizar', 'banner'=>$banner, 'id'=>$id ];

        return View('admin/banners-form', $data);
    }

    public function atualizar()
    {
        ini_set('memory_limit', '128M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBBanners = new \App\Models\BannersModel();

        $post = $this->request->getPost();

        $ret = [];
        $err = false;

        if( empty( $post[ 'id' ] ) )
        {
            $err[ 'id' ] = 'ID não encontrado.';
        }

        if( empty( $post[ 'ban_titulo' ] ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>[ 'ban_titulo'=>'Campo em branco.' ] ];
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>$err ];
        }
        else
        {
            $save[ 'ban_id' ]     = $post[ 'id' ];
            $save[ 'ban_titulo' ] = $post[ 'ban_titulo' ];
            $save[ 'ban_link' ]   = $post[ 'ban_link' ];
            $save[ 'ban_ordem' ]   = $post[ 'ban_ordem' ];
            $save[ 'ban_ativo' ]  = $post[ 'ban_ativo' ];

            // $old = $DBBanners->getById( $post[ 'id' ] );

            // $arquivo = $this->request->getFile( 'ban_arquivo' );

            // if( !empty( $arquivo ) && $arquivo->isValid() )
            // {
            //     $arquivoNome = $arquivo->getRandomName();
            //     $arquivo->move( FCPATH.'arquivos/banners', $arquivoNome );

            //     if( !empty( $old->ban_caminho_imagem ) && file_exists( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem ) && is_file( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem ) )
            //     {
            //         unlink( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem );
            //     }

            //     $save[ 'ban_caminho_imagem' ] = $arquivoNome;
            // }

            $DBBanners->update( $post[ 'id' ], $save );

            addLog( [ 'log_descricao'=>'Banner atualizado: id='.$save[ 'ban_id' ].', titulo='.$save[ 'ban_titulo' ] ] );

            $ret = [ 'status'=>true, 'message'=>'Dados alterados com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function cadastrar()
    {
        ini_set('memory_limit', '128M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBBanners = new \App\Models\BannersModel();

        $post = $this->request->getPost();

        $ret = [];

        if( empty( $post[ 'ban_titulo' ] ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao salvar dados', 'errors'=>[ 'ban_titulo'=>'Campo em branco.' ] ];
        }
        else
        {
            $save[ 'ban_titulo' ] = $post[ 'ban_titulo' ];
            $save[ 'ban_link' ]   = $post[ 'ban_link' ];
            $save[ 'ban_ordem' ]   = $post[ 'ban_ordem' ];
            $save[ 'ban_ativo' ]  = $post[ 'ban_ativo' ];

            $arquivo = $this->request->getFile( 'ban_arquivo' );

            if( !empty( $arquivo ) && $arquivo->isValid() )
            {
                list( $width, $height ) = getimagesize( $arquivo->getTempName() );

                if( $width!='1920' || $height!='450' )
                {
                    $ret = [ 'status'=>false, 'message'=>'As dimensões da imagens enviada é inválida. A imagem de ser exatamente 1920x450.', 'errors'=>[ 'ban_arquivo'=>'Dimensões inválidas.' ] ];
                }
                else
                {
                    $arquivoNome = $arquivo->getRandomName();
                    $arquivo->move( FCPATH.'arquivos/banners', $arquivoNome );
    
                    $save[ 'ban_caminho_imagem' ] = $arquivoNome;

                    $DBBanners->save( $save );
                    $idBanner = $DBBanners->insertID();
        
                    addLog( [ 'log_descricao'=>'Banner cadastrado: id='.$idBanner.', titulo='.$save[ 'ban_titulo' ] ] );
        
                    $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
                }
            }
            else
            {
                $ret = [ 'status'=>false, 'message'=>'O arquivo enviado é inválido.', 'errors'=>[ 'ban_arquivo'=>'Arquivo inválido.' ] ];
            }
        }

        return $this->response->setJSON( $ret );
	}

    public function deletar( $id )
    {
        $DBBanners = new \App\Models\BannersModel();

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
            $old = $DBBanners->getById( $id );

            if( !empty( $old->ban_caminho_imagem ) && file_exists( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem ) && is_file( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem ) )
            {
                unlink( FCPATH.'arquivos/banners/'.$old->ban_caminho_imagem );
            }

            $DBBanners->delete( $id );
            addLog( [ 'log_descricao'=>'Banner excluído: id='.$id.', titulo='.$old->ban_titulo ] );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

}
