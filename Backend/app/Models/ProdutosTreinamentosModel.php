<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutosTreinamentosModel extends Model
{
    protected $table      = 'rowa_produtos_treinamentos';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'rel_id_produto', 'rel_id_treinamento' ];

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

    function getByTrainingId( $id )
    {
        $this->select( 'rowa_produtos.pro_id, rowa_produtos.pro_nome' );
        $this->join( 'rowa_produtos', 'rowa_produtos.pro_id=rowa_produtos_treinamentos.rel_id_produto', 'LEFT' );
        $this->where( 'rowa_produtos_treinamentos.rel_id_treinamento', $id );

        return $this->get()->getResult();
    }

    function deleteByTrainingId( $id )
    {
        $this->where( 'rel_id_treinamento', $id );
        return $this->delete();
    }

}