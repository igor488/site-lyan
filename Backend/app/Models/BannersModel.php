<?php

namespace App\Models;

use CodeIgniter\Model;

class BannersModel extends Model
{
    protected $table      = 'rowa_banners';
    protected $primaryKey = 'ban_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'ban_caminho_imagem', 'ban_titulo', 'ban_dimensoes', 'ban_link', 'ban_ordem', 'ban_ativo' ];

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
        return $this->orderBy( 'ban_titulo', 'asc' )->findAll();
    }

    function listarBannersHome()
    {
        $this->select( 'rowa_banners.ban_caminho_imagem, rowa_banners.ban_titulo, rowa_banners.ban_link' );
        $this->where( [ 'rowa_banners.ban_ativo' => '1' ] );
        $this->orderBy( 'rowa_banners.ban_ordem asc' );

        return $this->get()->getResult();
    }

}