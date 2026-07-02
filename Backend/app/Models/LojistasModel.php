<?php

namespace App\Models;

use CodeIgniter\Model;

class LojistasModel extends Model {

    protected $table = 'rowa_lojistas';
    protected $primaryKey = 'loj_id';

    protected $returnType = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'loj_token',
        'loj_nome_fantasia',
        'loj_razao_social',
        'loj_cnpj',
        'loj_id_cidade',
        'loj_email',
        'loj_whatsapp',
        'loj_auth_url',
        'loj_auth_dimensionamento',
        'loj_auth_produtos',
        'loj_auth_catalogo',
        'loj_observacoes',
        'loj_data_cadastro'
    ];

    function __construct() {
        parent::__construct();
    }

    public function getById($id) {
        return $this->find($id);
    }

    public function findByToken($token) {
        $this->select('loj_id, loj_nome_fantasia, loj_auth_url, loj_auth_dimensionamento, loj_auth_catalogo, loj_auth_produtos');
        $this->where('loj_token', $token);
        return $this->get()->getRow();
    }

    function listarDados(){
        $this->select('*');
        $this->join('rowa_cidades', 'loj_id_cidade=cid_id', 'LEFT');
        $this->orderBy('loj_nome_fantasia');
        return $this->get()->getResult();
    }

    function getTotal(){
        return $this->countAllResults();
    }

}