<?php

namespace App\Models;

use CodeIgniter\Model;

class TextosModel extends Model
{
    protected $table      = 'rowa_textos_site';
    protected $primaryKey = 'txt_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'txt_descricao', 'txt_tipo', 'txt_valor' ];

    // protected $db;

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
}