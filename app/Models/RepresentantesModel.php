<?php

namespace App\Models;

use CodeIgniter\Model;

class RepresentantesModel extends Model
{
    protected $table      = 'rowa_assistencias_vendedores';
    protected $primaryKey = 'arr_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'arr_tipo',
        'arr_nome',
        'arr_endereco',
        'arr_cep',
        'arr_id_cidade',
        'arr_geo_latitude',
        'arr_geo_longitude',
        'arr_contatos'
    ];

    function __construct() {
        parent::__construct();
    }

    public function getById($id) {
        return $this->find($id);
    }

    function listarDados() {
        $this->select( 'rowa_assistencias_vendedores.arr_id, rowa_assistencias_vendedores.arr_tipo, rowa_assistencias_vendedores.arr_nome, rowa_assistencias_vendedores.arr_data_inserido, rowa_assistencias_vendedores.arr_data_ultima_alteracao, rowa_cidades.cid_nome, rowa_cidades.cid_estado_uf' );
        $this->join( 'rowa_cidades', 'rowa_assistencias_vendedores.arr_id_cidade=rowa_cidades.cid_id', 'LEFT' );
        return $this->get()->getResult();
    }

    function listarDadosSite($tipo = 'Assistência') {
        $this->select( 'rowa_assistencias_vendedores.arr_id, rowa_assistencias_vendedores.arr_nome, rowa_assistencias_vendedores.arr_tipo, rowa_assistencias_vendedores.arr_endereco, rowa_assistencias_vendedores.arr_cep, rowa_assistencias_vendedores.arr_geo_latitude, rowa_assistencias_vendedores.arr_geo_longitude, rowa_assistencias_vendedores.arr_contatos, rowa_cidades.cid_nome, rowa_cidades.cid_estado_uf' );
        $this->join( 'rowa_cidades', 'rowa_assistencias_vendedores.arr_id_cidade=rowa_cidades.cid_id', 'LEFT' );
        $this->where( 'rowa_assistencias_vendedores.arr_tipo', $tipo );
        $this->orderBy( 'rowa_assistencias_vendedores.arr_nome' );
        return $this->get()->getResult();
    }

    function getContatos($arr_id) {
        $this->select(
            'rowa_assistencias_vendedores.arr_nome AS nome,
            rowa_assistencias_vendedores.arr_endereco AS endereco,
            rowa_assistencias_vendedores.arr_cep AS cep,
            rowa_assistencias_vendedores.arr_contatos AS contatos,
            CONCAT(rowa_cidades.cid_nome," - ", rowa_cidades.cid_estado_uf) as cidade'
        );
        $this->join('rowa_cidades', 'rowa_assistencias_vendedores.arr_id_cidade=rowa_cidades.cid_id', 'LEFT');
        $this->where('rowa_assistencias_vendedores.arr_tipo', 'Assistência');
        $this->where('rowa_assistencias_vendedores.arr_id', $arr_id);
        return $this->get()->getRow();
    }
    
    function getTotalSellers() {
        $this->where( 'arr_tipo', 'Vendedor' );
        return $this->countAllResults();
    }
    
    function getTotalAssistance() {
        $this->where( 'arr_tipo !=', 'Vendedor' );
        return $this->countAllResults();
    }

    function listaGeolocalizacoes() {
        $this->select(
            'rowa_assistencias_vendedores.arr_id,
            rowa_assistencias_vendedores.arr_geo_latitude,
            rowa_assistencias_vendedores.arr_geo_longitude,
            0 as distancia'
        );
        $this->where('rowa_assistencias_vendedores.arr_tipo', 'Assistência');
        return $this->get()->getResult();
    }

}