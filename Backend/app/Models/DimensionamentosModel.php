<?php

namespace App\Models;

use CodeIgniter\Model;

class DimensionamentosModel extends Model
{
    protected $table      = 'rowa_dimensionamentos';
    protected $primaryKey = 'cdim_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'cdim_id', 'cdim_nome', 'cdim_email', 'cdim_telefone', 'cdim_infos', 'cdim_data', 'cdim_ip', 'cdim_navegador', 'cdim_origem' ];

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
        return $this->orderBy( 'cdim_id', 'desc' )->findAll();
    }

    function getTotal()
    {
        return $this->countAllResults();
    }

}