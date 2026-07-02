<?php

namespace App\Models;

use CodeIgniter\Model;

class LogDownloadModel extends Model
{
    protected $table      = 'rowa_log_downloads';
    protected $primaryKey = 'down_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'down_id_produto',
        'down_id_arq_produto',
        'down_id_arquivo',
        'down_nome_aquivo',
        'down_ip',
        'down_navegador'
    ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    function getTotal()
    {
        $this->select( 'COUNT(rowa_log_downloads.down_id) AS TOTAL' );
        $q = $this->get()->getRow();
        return $q->TOTAL;
    }

    public function saveLogFile($save){

        $request = \Config\Services::request();

        $save['down_ip'] = $request->getIPAddress();
        $save['down_navegador'] = $request->getUserAgent()->getAgentString();

        $this->save($save);
        
    }

    function listarDadosView()
    {
        return $this->query('SELECT * FROM view_rowa_log_downloads ORDER BY down_nome_aquivo')->getResult();
    }
}