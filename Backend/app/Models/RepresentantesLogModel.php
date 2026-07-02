<?php

namespace App\Models;

use CodeIgniter\Model;

class RepresentantesLogModel extends Model {

    protected $table = 'rowa_assistencias_vendedores_log_consultas';
    protected $primaryKey = 'avlog_id';

    protected $returnType = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'avlog_av',
        'avlog_tipo',
        'avlog_id_ref',
        'avlog_nome',
        'avlog_email',
        'avlog_telefone',
        'avlog_payload',
        'avlog_ip',
        'avlog_navegador'
    ];

    function __construct() {
        parent::__construct();
    }

    public function getById($id) {
        return $this->find($id);
    }

    public function listarDados() {
        $q = $this->query(
            'SELECT
                avlog.*,
                arr_nome,
                CONCAT(cid_nome," - ",cid_estado_uf) as cidade
            FROM (
                SELECT
                    avlog_id,
                    avlog_id_ref,
                    avlog_tipo,
                    IF(
                        avlog_id_ref IS NULL,
                        avlog_av,
                        (SELECT l2.avlog_av FROM rowa_assistencias_vendedores_log_consultas AS l2 WHERE l2.avlog_id=l1.avlog_id_ref)
                    ) AS arr_ref_id,
                    avlog_nome,
                    avlog_email,
                    avlog_telefone,
                    avlog_payload,
                    avlog_ip,
                    avlog_navegador,
                    avlog_data
                FROM rowa_assistencias_vendedores_log_consultas AS l1
            ) AS avlog
                LEFT JOIN rowa_assistencias_vendedores ON avlog.arr_ref_id=arr_id
                LEFT JOIN rowa_cidades ON arr_id_cidade=cid_id
            ORDER BY avlog.avlog_id DESC'
        );
        return $q->getResult();
    }

}