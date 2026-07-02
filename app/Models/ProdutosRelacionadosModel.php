<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutosRelacionadosModel extends Model
{
    protected $table      = 'rowa_produtos_relacionados';
    // protected $primaryKey = 'arq_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'rel_id_produto_1', 'rel_id_produto_2' ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    function listarDados()
    {
        return $this->get()->getResult();
    }

    function getByProduct( $product )
    {
        // SELECT rowa_produtos_relacionados.rel_id_produto_2 AS pro_id, rowa_produtos.pro_nome AS pro_nome
        // FROM rowa_produtos_relacionados  
        // LEFT JOIN rowa_produtos ON rowa_produtos_relacionados.rel_id_produto_2=rowa_produtos.pro_id 
        // WHERE rowa_produtos_relacionados.rel_id_produto_1=2

        $this->select( 'rowa_produtos_relacionados.rel_id_produto_2 AS pro_id, rowa_produtos.pro_nome AS pro_nome' );
        // $this->from( 'rowa_produtos_relacionados' );
        $this->join( 'rowa_produtos', 'rowa_produtos_relacionados.rel_id_produto_2=rowa_produtos.pro_id', 'LEFT' );
        $this->where( 'rowa_produtos_relacionados.rel_id_produto_1', $product );
        return $this->get()->getResult();
    }

    function getProductRelations( $product )
    {
        $this->where( 'rel_id_produto_1', $product );
        $this->orWhere( 'rel_id_produto_2', $product );
        return $this->get()->getResult();
    }

    function deleteProductRelations( $product )
    {
        $this->where( 'rel_id_produto_1', $product );
        return $this->delete();
    }

    function deleteAllProductRelations( $product )
    {
        $this->where( 'rel_id_produto_1', $product );
        $this->orWhere( 'rel_id_produto_2', $product );
        return $this->delete();
    }
}