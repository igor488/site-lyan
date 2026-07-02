<?php

namespace App\Models;

use CodeIgniter\Model;

class CidadesModel extends Model
{
    protected $table      = 'rowa_cidades';
    protected $primaryKey = 'cid_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'cid_nome', 'cid_estado_uf', 'cid_estado_nome' ];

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
        return $this->orderBy( 'cid_nome', 'asc' )->findAll();
    }

}