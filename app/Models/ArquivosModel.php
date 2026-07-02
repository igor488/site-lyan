<?php

namespace App\Models;

use CodeIgniter\Model;

class ArquivosModel extends Model
{
    protected $table      = 'rowa_arquivos';
    protected $primaryKey = 'arq_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'arq_titulo', 'arq_categoria', 'arq_agrupamento', 'arq_link_youtube', 'arq_img_dimensoes', 'arq_caminho_arquivo', 'arq_tamanho_bytes' ];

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
        $this->select('rowa_arquivos.*, view_rowa_log_downloads.TOTAL_DOWNLOADS as total_downloads');
        $this->join('view_rowa_log_downloads', 'rowa_arquivos.arq_id=view_rowa_log_downloads.down_id_arquivo', 'LEFT');
        $this->groupBy('rowa_arquivos.arq_id');
        return $this->get()->getResult();
    }

    function listarDownloads($categoria = null)
    {
        $this->select( 'rowa_arquivos.arq_id as id, "arquivos" as tipo_download, "" as arq_tipo_arquivo, rowa_arquivos.arq_titulo, rowa_arquivos.arq_link_youtube, rowa_arquivos.arq_img_dimensoes, rowa_arquivos.arq_caminho_arquivo, rowa_arquivos.arq_tamanho_bytes, "downloads" as caminho' );

        if(!is_null($categoria)){
            $this->where( 'rowa_arquivos.arq_categoria', $categoria );
        }

        return $this->get()->getResult();
    }

    function getGroupings()
    {
        $this->select( 'DISTINCT arq_agrupamento', false );
        $this->where( 'TRIM( COALESCE( arq_agrupamento, "" ) ) <> ""', false );
        $this->orderBy( 'arq_agrupamento', 'ASC' );

        return $this->get()->getResult();
    }

}