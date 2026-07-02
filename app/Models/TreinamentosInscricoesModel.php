<?php

namespace App\Models;

use CodeIgniter\Model;

class TreinamentosInscricoesModel extends Model
{
    protected $table      = 'rowa_treinamentos_inscricoes';
    protected $primaryKey = 'ins_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'ins_id_treinamento', 'ins_nome', 'ins_rg', 'ins_telefone', 'ins_email', 'ins_empresa', 'ins_empresa_cnpj', 'ins_ip', 'ins_navegador' ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    function listarDados($id)
    {
        $this->where( 'ins_id_treinamento', $id );
        return $this->get()->getResult();
    }

    function getTotalByTrainingId( $id )
    {
        $this->where( 'ins_id_treinamento', $id );
        return $this->countAllResults();
    }

    function deleteByTrainingId( $id )
    {
        $this->where( 'ins_id_treinamento', $id );
        return $this->delete();
    }
}