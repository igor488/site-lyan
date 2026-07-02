<?php

namespace App\Models;

use CodeIgniter\Model;

class LinhasModel extends Model
{
    protected $table      = 'rowa_produtos_linhas';
    protected $primaryKey = 'linha_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'linha_nome', 'linha_slug', 'linha_icone', 'linha_grupo', 'linha_ordem', 'linha_meta_title' ];

    function __construct()
    {
        parent::__construct();
    }

    public function getById( $id )
    {
        return $this->find( $id );
    }

    public function getBySlug( $slug )
    {
        $this->select( 'rowa_produtos_linhas.linha_id, rowa_produtos_linhas.linha_nome, rowa_produtos_linhas.linha_meta_title' )->where( [ 'rowa_produtos_linhas.linha_slug' => $slug ] );

        $row = $this->get()->getResult();

        return $row;
    }

    function listarDados()
    {
        $this->select( 'rowa_produtos_linhas.linha_id, rowa_produtos_linhas.linha_nome, rowa_produtos_linhas.linha_grupo, rowa_produtos_linhas.linha_ordem, (SELECT COUNT(rowa_produtos.pro_id) FROM rowa_produtos WHERE rowa_produtos.pro_id_linha=rowa_produtos_linhas.linha_id) as qtd_produtos' );
        $this->orderBy( 'rowa_produtos_linhas.linha_nome' );
        return $this->get()->getResult();
    }

    function listarSelect()
    {
        $this->select( 'rowa_produtos_linhas.linha_id, rowa_produtos_linhas.linha_nome' );
        return $this->get()->getResult();
    }

    function listarLinhasSite()
    {
        $this->select(
            'rowa_produtos_linhas.linha_id,
            rowa_produtos_linhas.linha_nome,
            rowa_produtos_linhas.linha_slug,
            rowa_produtos_linhas.linha_icone,
            rowa_produtos_linhas.linha_grupo,
            (SELECT COUNT(rowa_produtos.pro_id) FROM rowa_produtos WHERE rowa_produtos.pro_id_linha=rowa_produtos_linhas.linha_id AND rowa_produtos.pro_ativo=1) as qtd_produtos');

        $this->orderBy('rowa_produtos_linhas.linha_grupo DESC, rowa_produtos_linhas.linha_ordem');

        return $this->get()->getResult();
    }

    function listarLinhasMenu()
    {
        $this->select( 'linha_grupo' );
        $this->groupBy( 'linha_grupo' );
        $this->orderBy( 'linha_grupo DESC' );

        return $this->get()->getResult();
    }

    function checkSlug( $slug, $id )
    {
        $q = $this->query( 'SELECT * FROM '.$this->table.' WHERE linha_slug = "'.$this->escapeLikeString( $slug ).'"'.($id==''?'':' and linha_id !='.$id ));

        return $q->getResult();
    }

    function getTotal()
    {
        return $this->countAllResults();
    }

}