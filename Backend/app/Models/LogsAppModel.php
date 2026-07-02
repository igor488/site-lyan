<?php

namespace App\Models;

use CodeIgniter\Model;

class LogsAppModel extends Model
{
    protected $table      = 'rowa_log_app';
    protected $primaryKey = 'logapp_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'logapp_tipo',
        'logapp_json',
        'logapp_ip',
        'logapp_navegador'
    ];

    function __construct() {
        parent::__construct();
    }

    public function getById($id) {
        return $this->find($id);
    }

    function listarDados() {
        $this->select(
            "rowa_log_app.logapp_id,
            rowa_log_app.logapp_tipo,
            rowa_log_app.logapp_json,
            rowa_log_app.logapp_ip,
            rowa_log_app.logapp_navegador,
            rowa_log_app.logapp_data,
            IF(
                logapp_navegador REGEXP 'Android' = 1,
                'Android',
                IF(
                  logapp_navegador REGEXP 'iPhone|iPad|iPod' = 1,
                  'iOS',
                  'Outro'
                )
            ) AS OS"
        );
        $this->orderBy('rowa_log_app.logapp_data DESC');
        return $this->get()->getResult();
    }

    function listarOSs() {
        $this->select(
            "IF(
                logapp_navegador REGEXP 'Android' = 1,
                'Android',
                IF(
                  logapp_navegador REGEXP 'iPhone|iPad|iPod' = 1,
                  'iOS',
                  'Outros'
                )
            ) AS os,
            COUNT(logapp_id) AS total"
        );
        $this->groupBy('os');
        $this->orderBy('os');
        return $this->get()->getResult();
    }

    function totalLogs() {
        $this->select('COUNT(logapp_id) AS total_geral');
        return $this->get()->getRow()->total_geral;
    }

    function listarTotalPorAtividade(){
        $this->select('rowa_log_app.logapp_tipo, count(logapp_id) as total');
        $this->groupBy('rowa_log_app.logapp_tipo');
        $this->orderBy('rowa_log_app.logapp_tipo');
        return $this->get()->getResult();
    }

    function getTotalAtividades(){
        return $this->countAllResults();
    }

}