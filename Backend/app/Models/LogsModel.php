<?php

namespace App\Models;

use CodeIgniter\Model;

class LogsModel extends Model
{
    protected $table      = 'rowa_log';
    protected $primaryKey = 'log_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'log_id_usuario', 'log_descricao', 'log_payload', 'log_ip', 'log_navegador' ];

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
        $this->select( 'rowa_log.log_id, rowa_log.log_descricao, rowa_log.log_payload, rowa_log.log_data, rowa_log.log_ip, rowa_log.log_navegador, rowa_usuarios.usu_nome' );
        $this->join( 'rowa_usuarios', 'rowa_log.log_id_usuario=rowa_usuarios.usu_id', 'LEFT' );
        $q = $this->get()->getResult();
        return $q;
    }
}