<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Produtos extends BaseController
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

        helper( 'number_helper' );

		$DBProdutos = new \App\Models\ProdutosModel();
		$data[ 'produtos' ] = $DBProdutos->listarDados(null, false, true);

        return View('admin/produtos', $data);
    }

    public function formularioNovo()
    {
        isLoggedIn();

		$DBProdutos = new \App\Models\ProdutosModel();
		$produtos = $DBProdutos->listarSelect();

        $DBLinhas = new \App\Models\LinhasModel();
		$linhas = $DBLinhas->listarSelect();

        $data = [ 'acao'=>'cadastrar', 'db_produtos'=>$produtos, 'db_linhas'=>$linhas ];

        return View('admin/produtos-form', $data);
    }

    public function formularioEditar( $id )
    {
        isLoggedIn();

        helper( 'number_helper' );

        $DBLinhas = new \App\Models\LinhasModel();
		$linhas = $DBLinhas->listarSelect();

		$DBProdutos = new \App\Models\ProdutosModel();

        $DBProdutosImagens = new \App\Models\ProdutosImagensModel();
        $DBProdutosArquivos = new \App\Models\ProdutosArquivosModel();
        $DBProdutosRelacionados = new \App\Models\ProdutosRelacionadosModel();

		$produtos = $DBProdutos->listarSelect();

        $produto = $DBProdutos->getById( $id );

        $principal = $DBProdutosImagens->getProductMainImage( $id );

        $imagens   = $DBProdutosImagens->getImagesFromProduct( $id );
        $arquivos  = $DBProdutosArquivos->getByProduct( $id );
        $relacionados = $DBProdutosRelacionados->getByProduct( $id );

        $jsonDimensionamento = json_decode($produto->pro_pressoes_dimensionamento, true);

        $produto->principal = $principal[ 0 ];
        $produto->imagens   = $imagens;
        $produto->arquivos  = $arquivos;
        $produto->produtos_relacionados = $relacionados;

        $data = [ 'acao'=>'atualizar', 'id'=>$id, 'produto'=>$produto, 'db_linhas'=>$linhas, 'db_produtos'=>$produtos, 'jsonDimensionamento'=>$jsonDimensionamento ];

        return View('admin/produtos-form', $data);
    }

    public function atualizar()
    {
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBProdutos = new \App\Models\ProdutosModel();
        $DBProdutosImagens = new \App\Models\ProdutosImagensModel();
        $DBProdutosArquivos = new \App\Models\ProdutosArquivosModel();
        $DBProdutosRelacionados = new \App\Models\ProdutosRelacionadosModel();

        $post = $this->request->getPost();

        $idProduto = $post[ 'produto_id' ];

        $save[ 'pro_id' ] = $idProduto;
        $save[ 'pro_id_linha' ] = $post[ 'pro_linha' ];

        $save[ 'pro_nome' ] = $post[ 'pro_nome' ];
        $save[ 'pro_slug' ] = $post[ 'pro_slug' ];

        $save[ 'pro_ordem' ] = is_numeric($post[ 'pro_ordem' ]) ? (int)$post[ 'pro_ordem' ] : 0;

        $save[ 'pro_descricao' ]     = $post[ 'pro_descricao' ];
        $save[ 'pro_meta_title' ]    = trim($post[ 'pro_meta_title' ]);
        $save[ 'pro_link_youtube' ]  = (trim($post[ 'pro_link_youtube' ]) != '' ? trim($post[ 'pro_link_youtube' ]) : null);
        $save[ 'pro_link_youtube_listar' ]      = $post[ 'pro_link_youtube_listar' ];
        $save[ 'pro_destaque' ]      = $post[ 'pro_destaque' ];
        $save[ 'pro_exibe_dimensionamento' ] = $post[ 'pro_exibe_dimensionamento' ];
        $save[ 'pro_descontinuado' ] = $post[ 'pro_descontinuado' ];
        
        $save[ 'pro_pressoes_dimensionamento' ] = $post[ 'pro_pressoes_dimensionamento' ];

        $save[ 'pro_ativo' ] = $post[ 'pro_ativo' ];

        $excluirImagens  = $post[ 'excluir_img' ] ?? null;
        $excluirArquivos = $post[ 'excluir_arquivos' ] ?? null;
        $editarArquivos  = $post[ 'editar_arquivos' ] ?? null;
        $listarArquivos  = $post[ 'editar_arquivos_lista' ] ?? null;

        $imgPrincipal = $this->request->getFile( 'img_principal' );
        $imagens      = $this->request->getFileMultiple( 'imagens' );
        $arquivos     = $this->request->getFileMultiple( 'arq_arquivo' );

        $error = false;
        $errorFields = [];

        if( !empty( $imgPrincipal ) && !empty( $imgPrincipal->getName() ) && $imgPrincipal->isValid() )
        {
            list( $width, $height ) = getimagesize( $imgPrincipal->getTempName() );

            if( $width!='500' || $height!='500' )
            {
                $error = true;
                $errorFields[] = [ 'img_principal'=>'Dimensões inválidas.' ];
            }
        }

        if( !empty( $imagens ) && count( $imagens ) > 0 )
        {
            foreach( $imagens AS $oiIndex => $outraImagem )
            {
                if( !empty( $outraImagem ) && !empty( $outraImagem->getName() ) && $outraImagem->isValid() )
                {
                    list( $width, $height ) = getimagesize( $outraImagem->getTempName() );

                    if( $width!='500' || $height!='500' )
                    {
                        $error = true;
                        $errorFields[] = [ 'imagens['.$oiIndex.']'=>'Dimensões inválidas.' ];
                    }
                }
            }
        }

        if( $error )
        {
            $ret = [ 'status'=>false, 'message'=>'As dimensões da imagem enviada é inválida. A imagem de ser exatamente 500x500.', 'errors'=>$errorFields ];
        }
        else
        {
            $DBProdutos->atualizar( $save );
            addLog( [ 'log_descricao'=>'Produto atualizado: id='.$idProduto.', nome='.$save[ 'pro_nome' ] ] );

            if( !empty( $imgPrincipal ) && $imgPrincipal->isValid() )
            {
                $principal = $DBProdutosImagens->getProductMainImage( $idProduto );
                $principal = $principal[ 0 ];

                if( !empty( $principal->img_caminho ) && file_exists( FCPATH.'arquivos/produtos/imagens/'.$principal->img_caminho ) && is_file( FCPATH.'arquivos/produtos/imagens/'.$principal->img_caminho ) )
                {
                    unlink( FCPATH.'arquivos/produtos/imagens/'.$principal->img_caminho );
                }

                if( !empty( $principal->img_id ) && is_numeric( $principal->img_id ) )
                {
                    $DBProdutosImagens->delete( $principal->img_id );
                }

                $imgPrincipalNome = $imgPrincipal->getRandomName();
                $imgPrincipal->move( FCPATH.'arquivos/produtos/imagens', $imgPrincipalNome );

                $saveImages = [ 'img_id_produto'=>$idProduto, 'img_tipo'=>'principal', 'img_caminho'=>$imgPrincipalNome ];

                $DBProdutosImagens->save( $saveImages );
            }

            if( !empty( $excluirImagens ) )
            {
                foreach( $excluirImagens AS $eImagem )
                {   
                    if( !empty( $eImagem ) && is_numeric( $eImagem ) )
                    {
                        $img = $DBProdutosImagens->getById( $eImagem );

                        if( !empty( $img->img_caminho ) && file_exists( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho ) && is_file( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho ) )
                        {
                            unlink( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho );
                        }

                        $DBProdutosImagens->delete( $eImagem );
                    }
                }
            }

            if( !empty( $imagens ) && count( $imagens ) > 0 )
            {
                foreach( $imagens AS $oiIndex => $outraImagem )
                {
                    if( !empty( $outraImagem ) && $outraImagem->isValid() )
                    {
                        $outraImagemNome = $outraImagem->getRandomName();
                        $outraImagem->move( FCPATH.'arquivos/produtos/imagens', $outraImagemNome );

                        $saveImages = [ 'img_id_produto'=>$idProduto, 'img_tipo'=>'produto', 'img_caminho'=>$outraImagemNome ];

                        $DBProdutosImagens->save( $saveImages );
                    }
                }
            }

            if( !empty( $excluirArquivos ) )
            {
                foreach( $excluirArquivos AS $eArquivo )
                {   
                    if( !empty( $eArquivo ) && is_numeric( $eArquivo ) )
                    {
                        $arq = $DBProdutosArquivos->getById( $eArquivo );

                        if( !empty( $arq->arq_caminho ) && file_exists( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho ) && is_file( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho ) )
                        {
                            unlink( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho );
                        }

                        $DBProdutosArquivos->delete( $eArquivo );
                    }
                }
            }

            if( !empty( $editarArquivos ) )
            {
                foreach( $editarArquivos AS $eArqId=>$eArqType )
                {
                    $DBProdutosArquivos->updateFile( $eArqId, $eArqType );
                }
            }

            if( !empty( $listarArquivos ) )
            {
                foreach( $listarArquivos AS $eArqId=>$eArqList )
                {
                    $DBProdutosArquivos->updateFileList( $eArqId, $eArqList );
                }
            }

            if( !empty( $arquivos ) && count( $arquivos ) > 0 )
            {
                $arqTipo = $post[ 'arq_tipo' ];
                $arq_lista = $post[ 'arq_lista' ];

                foreach( $arquivos AS $aIndex => $arquivo )
                {
                    if( !empty( $arquivo ) && $arquivo->isValid() )
                    {
                        $arquivoNome = $arquivo->getRandomName();
                        $arquivo->move( FCPATH.'arquivos/produtos/arquivos', $arquivoNome );

                        $saveArquivo = [
                            'arq_id_produto' => $idProduto,
                            'arq_tipo_arquivo' => $arqTipo[ $aIndex ],
                            'arq_caminho' => $arquivoNome,
                            'arq_lista_downloads' => $arq_lista[ $aIndex ],
                            'arq_tamanho_bytes' => $arquivo->getSize()
                        ];

                        $DBProdutosArquivos->save( $saveArquivo );
                    }
                }
            }

            $relacionados = $post[ 'produtos_relacionados' ] ?? null;

            $DBProdutosRelacionados->deleteProductRelations( $idProduto );

            if( !empty( $relacionados ) )
            {
                foreach( $relacionados AS $rIndex => $relacionado )
                {
                    $saveRelacionado = [ 'rel_id_produto_1'=>$idProduto, 'rel_id_produto_2'=>$relacionado ];

                    $DBProdutosRelacionados->save( $saveRelacionado );
                }
            }

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function cadastrar()
    {

        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', '300');
        set_time_limit(300);

        $DBProdutos = new \App\Models\ProdutosModel();
        $DBProdutosImagens = new \App\Models\ProdutosImagensModel();
        $DBProdutosArquivos = new \App\Models\ProdutosArquivosModel();
        $DBProdutosRelacionados = new \App\Models\ProdutosRelacionadosModel();

        $post  = $this->request->getPost();

        $save[ 'pro_id_linha' ] = $post[ 'pro_linha' ];

        $save[ 'pro_nome' ] = $post[ 'pro_nome' ];
        $save[ 'pro_slug' ] = $post[ 'pro_slug' ];

        $save[ 'pro_ordem' ] = is_numeric($post[ 'pro_ordem' ]) ? (int)$post[ 'pro_ordem' ] : 0;

        $save[ 'pro_descricao' ]     = $post[ 'pro_descricao' ];
        $save[ 'pro_meta_title' ]     = trim($post[ 'pro_meta_title' ]);
        $save[ 'pro_link_youtube' ]  = (trim($post[ 'pro_link_youtube' ]) != '' ? trim($post[ 'pro_link_youtube' ]) : null);
        $save[ 'pro_link_youtube_listar' ] = $post[ 'pro_link_youtube_listar' ];
        $save[ 'pro_destaque' ]      = $post[ 'pro_destaque' ];
        $save[ 'pro_pressoes_dimensionamento' ] = $post[ 'pro_pressoes_dimensionamento' ];
        $save[ 'pro_descontinuado' ] = $post[ 'pro_descontinuado' ];
        $save[ 'pro_exibe_dimensionamento' ] = $post[ 'pro_exibe_dimensionamento' ];

        $save[ 'pro_ativo' ] = $post[ 'pro_ativo' ];

        $imgPrincipal = $this->request->getFile( 'img_principal' );
        $imagens      = $this->request->getFileMultiple( 'imagens' );
        $arquivos     = $this->request->getFileMultiple( 'arq_arquivo' );

        $error = false;
        $errorFields = [];

        if(empty($save[ 'pro_id_linha' ]) or !is_numeric($save[ 'pro_id_linha' ]) or $save[ 'pro_id_linha' ] == '-1'){
            return $this->response->setJSON([
                'status' => false,
                'message' => 'A linha do produto deve ser selecionada.',
                'errors' => $errorFields
            ]);
        }

        if( !empty( $imgPrincipal ) && $imgPrincipal->isValid() )
        {
            list( $width, $height ) = getimagesize( $imgPrincipal->getTempName() );

            if( $width!='500' || $height!='500' )
            {
                $error = true;
                $errorFields[] = [ 'img_principal'=>'Dimensões inválidas.' ];
            }
        }

        if( !empty( $imagens ) && count( $imagens ) > 0 )
        {
            foreach( $imagens AS $oiIndex => $outraImagem )
            {
                if( !empty( $outraImagem ) && $outraImagem->isValid() )
                {
                    list( $width, $height ) = getimagesize( $outraImagem->getTempName() );

                    if( $width!='500' || $height!='500' )
                    {
                        $error = true;
                        $errorFields[] = [ 'imagens['.$oiIndex.']'=>'Dimensões inválidas.' ];
                    }
                }
            }
        }

        if( $error )
        {
            $ret = [ 'status'=>false, 'message'=>'As dimensões da imagem enviada é inválida. A imagem de ser exatamente 500x500.', 'errors'=>$errorFields ];
        }
        else
        {
            $DBProdutos->save( $save );
            $idProduto = $DBProdutos->insertID();

            addLog( [ 'log_descricao'=>'Produto cadastrado: id='.$idProduto.', nome='.$save[ 'pro_nome' ] ] );

            if( !empty( $imgPrincipal ) && $imgPrincipal->isValid() )
            {
                $imgPrincipalNome = $imgPrincipal->getRandomName();
                $imgPrincipal->move( FCPATH.'arquivos/produtos/imagens', $imgPrincipalNome );

                $saveImages = [ 'img_id_produto'=>$idProduto, 'img_tipo'=>'principal', 'img_caminho'=>$imgPrincipalNome ];

                $DBProdutosImagens->save( $saveImages );
            }

            if( !empty( $imagens ) && count( $imagens ) > 0 )
            {
                foreach( $imagens AS $oiIndex => $outraImagem )
                {
                    if( !empty( $outraImagem ) && $outraImagem->isValid() )
                    {
                        $outraImagemNome = $outraImagem->getRandomName();
                        $outraImagem->move( FCPATH.'arquivos/produtos/imagens', $outraImagemNome );

                        $saveImages = [ 'img_id_produto'=>$idProduto, 'img_tipo'=>'produto', 'img_caminho'=>$outraImagemNome ];

                        $DBProdutosImagens->save( $saveImages );
                    }
                }
            }

            if( !empty( $arquivos ) && count( $arquivos ) > 0 )
            {
                $arqTipo = $post[ 'arq_tipo' ];
                $arq_lista = $post[ 'arq_lista' ];

                foreach( $arquivos AS $aIndex => $arquivo )
                {
                    if( !empty( $arquivo ) && $arquivo->isValid() )
                    {
                        $arquivoNome = $arquivo->getRandomName();
                        $arquivo->move( FCPATH.'arquivos/produtos/arquivos', $arquivoNome );

                        $saveArquivo = [
                            'arq_id_produto' => $idProduto,
                            'arq_tipo_arquivo' => $arqTipo[ $aIndex ],
                            'arq_caminho' => $arquivoNome,
                            'arq_lista_downloads' => $arq_lista[ $aIndex ],
                            'arq_tamanho_bytes' => $arquivo->getSize()
                        ];

                        $DBProdutosArquivos->save( $saveArquivo );
                    }
                }
            }

            $relacionados = $post[ 'produtos_relacionados' ] ?? null;

            if( !empty( $relacionados ) )
            {
                foreach( $relacionados AS $rIndex => $relacionado )
                {
                    $saveRelacionado = [ 'rel_id_produto_1'=>$idProduto, 'rel_id_produto_2'=>$relacionado ];

                    $DBProdutosRelacionados->save( $saveRelacionado );
                }
            }

            $ret = [ 'status'=>true, 'message'=>'Dados salvos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

    public function deletar( $id )
    {
        $DBProdutos = new \App\Models\ProdutosModel();
        $DBProdutosImagens = new \App\Models\ProdutosImagensModel();
        $DBProdutosArquivos = new \App\Models\ProdutosArquivosModel();
        $DBProdutosRelacionados = new \App\Models\ProdutosRelacionadosModel();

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
            $old  = $DBProdutos->getById( $id );
            $imagens  = $DBProdutosImagens->getAllProductImages( $id );
            $arquivos = $DBProdutosArquivos->getByProduct( $id );

            foreach( $imagens AS $img )
            {
                if( !empty( $img->img_caminho ) && file_exists( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho ) && is_file( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho ) )
                {
                    unlink( FCPATH.'arquivos/produtos/imagens/'.$img->img_caminho );
                }
            }

            foreach( $arquivos AS $arq )
            {
                if( !empty( $arq->arq_caminho ) && file_exists( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho ) && is_file( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho ) )
                {
                    unlink( FCPATH.'arquivos/produtos/arquivos/'.$arq->arq_caminho );
                }
            }

            $DBProdutosImagens->deleteAllProductImages( $id );
            $DBProdutosArquivos->deleteAllProductFiles( $id );
            $DBProdutosRelacionados->deleteAllProductRelations( $id );
            $DBProdutos->delete( $id );

            addLog( [ 'log_descricao'=>'Produto excluído: id='.$id.', nome='.$old->pro_nome ] );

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
            $DBProdutos = new \App\Models\ProdutosModel();

            $check = $DBProdutos->checkSlug( $nome, $id );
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
