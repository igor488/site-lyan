<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuariosModel extends Model
{
    protected $table      = 'rowa_usuarios';
    protected $primaryKey = 'usu_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'usu_nome', 'usu_login', 'usu_senha' ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    function listarLinhas()
    {
        return $this->get()->getResult();
    }

    function checkLogin( $login, $pass )
    {
        $this->where( 'usu_login', $login );
        $this->where( 'usu_senha', "SHA1('".$pass."')", false );
        $q = $this->get()->getRow();

        return $q;
    }
}