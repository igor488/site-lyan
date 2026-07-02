<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutosImagensModel extends Model
{
    protected $table      = 'rowa_produtos_imagens';
    protected $primaryKey = 'img_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'img_id_produto', 'img_tipo', 'img_caminho', 'img_data_inserida' ];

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

    function getImagesFromProduct( $product )
    {
        $this->where( 'img_id_produto', $product );
        $this->where( 'img_tipo', 'produto' );
        return $this->get()->getResult();
    }

    function getProductMainImage( $product )
    {
        $this->where( 'img_id_produto', $product );
        $this->where( 'img_tipo', 'principal' );
        return $this->get()->getResult();
    }

    function getAllProductImages( $product )
    {
        $this->where( 'img_id_produto', $product );
        return $this->get()->getResult();
    }

    function deleteAllProductImages( $product )
    {
        $this->where( 'img_id_produto', $product );
        return $this->delete();
    }
}