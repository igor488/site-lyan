<?php

namespace App\Models;

use CodeIgniter\Model;

class NovidadesModel extends Model
{
    protected $table      = 'rowa_novidades';
    protected $primaryKey = 'nov_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'nov_id_usuario', 'nov_titulo', 'nov_slug', 'nov_texto', 'nov_imagem_destaque_caminho', 'nov_ativa' ];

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
        $this->select( 'rowa_novidades.nov_id, rowa_novidades.nov_titulo, rowa_novidades.nov_ativa, rowa_novidades.nov_data_inserido, rowa_novidades.nov_data_ultima_alteracao' );
        return $this->get()->getResult();
    }

    function getNovidadeBySlug($slug)
    {
        $this->select( 'rowa_novidades.nov_titulo, rowa_novidades.nov_texto, rowa_novidades.nov_data_inserido' );
        $this->where( [ 'rowa_novidades.nov_ativa' => '1', 'rowa_novidades.nov_slug' => $slug ] );

        return $this->get()->getResult();
    }

    function listarNovidadesSite($limit = null)
    {
        $this->select( 'rowa_novidades.nov_titulo, rowa_novidades.nov_slug, rowa_novidades.nov_imagem_destaque_caminho' );
        $this->where( [ 'rowa_novidades.nov_ativa' => '1'] );
        $this->orderBy('rowa_novidades.nov_id', 'desc');

        if(!is_null($limit)){
            $this->limit($limit);
        }

        return $this->get()->getResult();
    }

    public function atualizar( $dados )
    {
        $this->set( 'nov_titulo', $dados[ 'nov_titulo' ] );
        $this->set( 'nov_slug', $dados[ 'nov_slug' ] );
        $this->set( 'nov_texto', $dados[ 'nov_texto' ] );
        $this->set( 'nov_ativa', $dados[ 'nov_ativa' ] );

        if( isset( $dados[ 'nov_imagem_destaque_caminho' ] ) )
        {
            $this->set( 'nov_imagem_destaque_caminho', $dados[ 'nov_imagem_destaque_caminho' ] );
        }

        $this->where( 'nov_id', $dados[ 'nov_id' ] );

        $this->update();
    }

    function checkSlug( $slug, $id=null )
    {
        $sql = 'SELECT * FROM '.$this->table.' WHERE nov_slug RLIKE "'.$this->escapeLikeString( $slug ).'(\-[0-9+])?"';

        if( !empty( $id ) )
        {
            $sql .= ' AND nov_id!='.$id;
        }

        $q = $this->query( $sql );

        return $q->getResult();
    }

    function getTotal()
    {
        return $this->countAllResults();
    }
}