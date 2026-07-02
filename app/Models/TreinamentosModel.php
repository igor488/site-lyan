<?php

namespace App\Models;

use CodeIgniter\Model;

class TreinamentosModel extends Model
{
    protected $table      = 'rowa_treinamentos';
    protected $primaryKey = 'tre_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [ 'tre_titulo', 'tre_tipo', 'tre_descricao', 'tre_link_youtube', 'tre_data', 'tre_horas', 'tre_duracao_horas', 'tre_ativo' ];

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
        return $this->get()->getResult();
    }

    function listarTreinamentosSite($tipo = 'Aberto')
    {
        $this->select( 'rowa_treinamentos.tre_id, rowa_treinamentos.tre_titulo, rowa_treinamentos.tre_tipo, rowa_treinamentos.tre_descricao, rowa_treinamentos.tre_link_youtube, rowa_treinamentos.tre_data, rowa_treinamentos.tre_horas, rowa_treinamentos.tre_duracao_horas' );
        $this->where( ['rowa_treinamentos.tre_ativo' => '1', 'rowa_treinamentos.tre_tipo' => $tipo] );
        $this->orderBy( 'rowa_treinamentos.tre_titulo' );

        return $this->get()->getResult();
    }

    public function listarProdutosRelacionados(){
        $this->select( 'rowa_treinamentos.tre_id, rowa_produtos.pro_nome, rowa_produtos.pro_slug' );
        $this->join( 'rowa_produtos_treinamentos', 'rowa_treinamentos.tre_id=rowa_produtos_treinamentos.rel_id_treinamento' , 'INNER' );
        $this->join( 'rowa_produtos', 'rowa_produtos_treinamentos.rel_id_produto=rowa_produtos.pro_id' , 'INNER' );
        $this->where( 'rowa_treinamentos.tre_ativo', '1' );
        $this->orderBy( 'rowa_produtos.pro_nome' );

        return $this->get()->getResult();
    }

    public function atualizar( $dados )
    {
        $this->set( 'tre_titulo', $dados[ 'tre_titulo' ] );
        $this->set( 'tre_tipo', $dados[ 'tre_tipo' ] );
        $this->set( 'tre_descricao', $dados[ 'tre_descricao' ] );
        $this->set( 'tre_link_youtube', $dados[ 'tre_link_youtube' ] );
        $this->set( 'tre_data', $dados[ 'tre_data' ] );
        $this->set( 'tre_horas', $dados[ 'tre_horas' ] );
        $this->set( 'tre_duracao_horas', $dados[ 'tre_duracao_horas' ] );
        $this->set( 'tre_ativo', $dados[ 'tre_ativo' ] );

        $this->where( 'tre_id', $dados[ 'tre_id' ] );

        $this->update();
    }

    function getTotal()
    {
        return $this->countAllResults();
    }

}