<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutosArquivosModel extends Model
{
    protected $table      = 'rowa_produtos_arquivos';
    protected $primaryKey = 'arq_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'arq_id_produto', 'arq_tipo_arquivo', 'arq_caminho', 'arq_tamanho_bytes', 'arq_lista_downloads', 'arq_data_inserido', 'arq_data_ultima_alteracao' ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    public function getByIdDownload( $arq_id )
    {
        $this->select( 'rowa_produtos_arquivos.arq_id_produto, rowa_produtos_arquivos.arq_caminho, rowa_produtos_arquivos.arq_tipo_arquivo, rowa_produtos.pro_nome' );
        $this->join( 'rowa_produtos', 'rowa_produtos_arquivos.arq_id_produto=rowa_produtos.pro_id', 'LEFT' );
        $this->where( 'rowa_produtos_arquivos.arq_id', $arq_id );

        return $this->get()->getRow();
    }

    function listarDados()
    {
        return $this->get()->getResult();
    }

    function getByProduct( $product )
    {
        $this->where( 'arq_id_produto', $product );
        return $this->get()->getResult();
    }

    function updateFile( $id, $type )
    {
        // UPDATE rowa_produtos_arquivos SET arq_tipo_arquivo='Manual' WHERE arq_id=7;
        $this->set( 'arq_tipo_arquivo', $type );
        $this->where( 'arq_id', $id );
        return $this->update();
    }

    function updateFileList( $id, $listar )
    {
        $this->set( 'arq_lista_downloads', $listar );
        $this->where( 'arq_id', $id );
        return $this->update();
    }

    function deleteAllProductFiles( $product )
    {
        $this->where( 'arq_id_produto', $product );
        return $this->delete();
    }
}