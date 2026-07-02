<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutosModel extends Model
{
    protected $table      = 'rowa_produtos';
    protected $primaryKey = 'pro_id';

    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'pro_id_linha',
        'pro_nome',
        'pro_slug',
        'pro_descricao',
        'pro_meta_title',
        'pro_link_youtube',
        'pro_link_youtube_listar',
        'pro_destaque',
        'pro_exibe_dimensionamento',
        'pro_pressoes_dimensionamento',
        'pro_data_criacao',
        'pro_data_ultima_alteracao',
        'pro_descontinuado',
        'pro_ordem',
        'pro_ativo'
    ];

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
        $this->select( 'rowa_produtos.pro_id, rowa_produtos.pro_nome, rowa_produtos.pro_descricao, rowa_produtos.pro_meta_title, rowa_produtos.pro_exibe_dimensionamento, rowa_produtos.pro_link_youtube, rowa_produtos.pro_descontinuado, rowa_produtos_linhas.linha_id, rowa_produtos_linhas.linha_nome, rowa_produtos_linhas.linha_slug, rowa_produtos_imagens.img_caminho' );
        $this->join( 'rowa_produtos_linhas', 'rowa_produtos.pro_id_linha=rowa_produtos_linhas.linha_id', 'LEFT' );
        $this->join( 'rowa_produtos_imagens', 'rowa_produtos.pro_id=rowa_produtos_imagens.img_id_produto AND rowa_produtos_imagens.img_tipo=\'principal\'', 'LEFT' );
        $this->where( [ 'rowa_produtos.pro_slug' => $slug, 'rowa_produtos.pro_ativo' => '1' ] );

        $row = $this->get()->getResult();

        return $row;
    }

    function listarDestaques()
    {
        $this->select( 'rowa_produtos.pro_nome, rowa_produtos.pro_slug, rowa_produtos_imagens.img_caminho' );
        $this->join( 'rowa_produtos_imagens', 'rowa_produtos.pro_id=rowa_produtos_imagens.img_id_produto AND rowa_produtos_imagens.img_tipo=\'principal\'', 'LEFT' );
        $this->where( [ 'rowa_produtos.pro_destaque' => '1', 'rowa_produtos.pro_ativo' => '1' ] );
        $this->orderBy( 'rowa_produtos.pro_nome', 'ASC' );
        $this->limit( '4' );

        $row = $this->get()->getResult();

        return $row;
    }

    function listarSelect()
    {
        $this->select( 'rowa_produtos.pro_id, rowa_produtos.pro_nome' );

        return $this->get()->getResult();
    }

    function listarDados($linha_id = null, $soAtivos = false, $lista_downloads = false)
    {
        $this->select('
            rowa_produtos.pro_id,
            rowa_produtos.pro_nome,
            rowa_produtos.pro_slug,
            rowa_produtos.pro_descricao,
            rowa_produtos_linhas.linha_nome,
            rowa_produtos.pro_destaque,
            rowa_produtos.pro_pressoes_dimensionamento,
            rowa_produtos.pro_ativo,
            rowa_produtos.pro_ordem,
            rowa_produtos.pro_descontinuado,
            rowa_produtos.pro_exibe_dimensionamento,
            rowa_produtos.pro_data_criacao,
            rowa_produtos.pro_data_ultima_alteracao,
            rowa_produtos_imagens.img_caminho'
            .($lista_downloads ? ', view_rowa_log_downloads.TOTAL_DOWNLOADS as total_downloads' : '')
        );

        $this->join( 'rowa_produtos_imagens', 'rowa_produtos.pro_id=rowa_produtos_imagens.img_id_produto AND rowa_produtos_imagens.img_tipo=\'principal\'', 'LEFT' );
        $this->join( 'rowa_produtos_linhas', 'rowa_produtos_linhas.linha_id=rowa_produtos.pro_id_linha', 'LEFT' );

        if($lista_downloads){
            $this->join('view_rowa_log_downloads', 'rowa_produtos.pro_id=view_rowa_log_downloads.down_id_produto', 'LEFT');
        }

        if(!is_null($linha_id)){
            $this->where( [ 'rowa_produtos_linhas.linha_id' => $linha_id ] );
        }

        if($soAtivos == true){
            $this->where( [ 'rowa_produtos.pro_ativo' => '1' ] );
        }

        $this->groupBy('rowa_produtos.pro_id');

        //$this->orderBy('rowa_produtos.pro_nome', 'ASC');
        $this->orderBy('rowa_produtos.pro_ordem, rowa_produtos.pro_nome', 'ASC');

        return $this->get()->getResult();
    }

    function listarImagensProduto($pro_id)
    {
        $this->select( 'rowa_produtos_imagens.img_caminho' );
        $this->join( 'rowa_produtos_imagens', 'rowa_produtos.pro_id=rowa_produtos_imagens.img_id_produto', 'LEFT' );
        $this->where( 'rowa_produtos.pro_id', $pro_id );
        $this->orderBy( 'rowa_produtos_imagens.img_tipo', 'ASC' );

        return $this->get()->getResult();
    }

    function listarDownloadsDoProduto($pro_id)
    {
        $this->select( 'rowa_produtos.pro_nome, rowa_produtos_arquivos.arq_tipo_arquivo, rowa_produtos_arquivos.arq_id, rowa_produtos_arquivos.arq_caminho, rowa_produtos_arquivos.arq_tamanho_bytes' );
        $this->join( 'rowa_produtos_arquivos', 'rowa_produtos.pro_id=rowa_produtos_arquivos.arq_id_produto', 'INNER' );
        $this->where( [ 'rowa_produtos.pro_ativo' => '1', 'rowa_produtos.pro_id' => $pro_id ] );

        return $this->get()->getResult();
    }

    function listarProdutosRelacionados($pro_id)
    {
        $this->select( 'p2.pro_id, p2.pro_nome, p2.pro_slug, rowa_produtos_imagens.img_caminho' );
        $this->join( 'rowa_produtos_relacionados', 'rowa_produtos.pro_id=rowa_produtos_relacionados.rel_id_produto_1', 'LEFT' );
        $this->join( 'rowa_produtos as p2', 'p2.pro_id=rowa_produtos_relacionados.rel_id_produto_2', 'LEFT' );
        $this->join( 'rowa_produtos_imagens', 'p2.pro_id=rowa_produtos_imagens.img_id_produto AND rowa_produtos_imagens.img_tipo=\'principal\'', 'LEFT' );
        $this->where( [ 'rowa_produtos.pro_ativo' => '1', 'p2.pro_ativo' => '1', 'rowa_produtos.pro_id' => $pro_id ] );

        return $this->get()->getResult();
    }

    function listarTreinamentosRelacionados($pro_id)
    {
        $this->select( 'rowa_treinamentos.tre_id, rowa_treinamentos.tre_titulo' );
        $this->join( 'rowa_produtos_treinamentos', 'rowa_produtos.pro_id=rowa_produtos_treinamentos.rel_id_produto', 'INNER' );
        $this->join( 'rowa_treinamentos', 'rowa_produtos_treinamentos.rel_id_treinamento=rowa_treinamentos.tre_id', 'INNER' );
        $this->where( [ 'rowa_produtos.pro_ativo' => '1', 'rowa_produtos.pro_id' => $pro_id ] );

        return $this->get()->getResult();
    }

    function listarDownloads($tipo = 'Manual')
    {
        $this->select( 'rowa_produtos_arquivos.arq_id as id, "produtos" as tipo_download, rowa_produtos_arquivos.arq_tipo_arquivo, rowa_produtos.pro_nome as arq_titulo, rowa_produtos.pro_descontinuado, rowa_produtos_arquivos.arq_caminho as arq_caminho_arquivo, rowa_produtos_arquivos.arq_tamanho_bytes, "produtos/arquivos" as caminho' );
        $this->join( 'rowa_produtos_arquivos', 'rowa_produtos.pro_id=rowa_produtos_arquivos.arq_id_produto', 'LEFT' );
        $this->where( [ 'rowa_produtos.pro_ativo' => '1', 'rowa_produtos_arquivos.arq_tipo_arquivo' => $tipo, 'rowa_produtos_arquivos.arq_lista_downloads' => '1' ] );

        return $this->get()->getResult();
    }

    function listarDownloadsVideos()
    {
        $this->select( 'rowa_produtos.pro_nome as arq_titulo, rowa_produtos.pro_slug, rowa_produtos.pro_descontinuado, rowa_produtos.pro_link_youtube as arq_link_youtube, "" as arq_caminho_arquivo, "" AS arq_tamanho_bytes, "youtube_produto" as caminho' );
        $this->where( 'rowa_produtos.pro_ativo', '1');
        $this->where( 'rowa_produtos.pro_link_youtube IS NOT NULL' );
        $this->where( 'rowa_produtos.pro_link_youtube != ""' );
        $this->where( 'rowa_produtos.pro_link_youtube_listar', '1');

        return $this->get()->getResult();
    }

    function getAllJSONDimensionamento(){
        $this->select( 'rowa_produtos.pro_nome, rowa_produtos.pro_slug, rowa_produtos.pro_pressoes_dimensionamento' );
        $this->where( [ 'rowa_produtos.pro_ativo' => '1', 'rowa_produtos.pro_descontinuado' => '0' ] );

        return $this->get()->getResult();
    }

    public function atualizar( $dados )
    {
        $this->set( 'pro_id_linha', $dados[ 'pro_id_linha' ] );
        $this->set( 'pro_nome', $dados[ 'pro_nome' ] );
        $this->set( 'pro_slug', $dados[ 'pro_slug' ] );
        $this->set( 'pro_ordem', $dados[ 'pro_ordem' ] );
        $this->set( 'pro_descricao', $dados[ 'pro_descricao' ] );
        $this->set( 'pro_meta_title', $dados[ 'pro_meta_title' ] );
        $this->set( 'pro_link_youtube', $dados[ 'pro_link_youtube' ] );
        $this->set( 'pro_link_youtube_listar', $dados[ 'pro_link_youtube_listar' ] );
        $this->set( 'pro_destaque', $dados[ 'pro_destaque' ] );
        $this->set( 'pro_descontinuado', $dados[ 'pro_descontinuado' ] );
        $this->set( 'pro_exibe_dimensionamento', $dados[ 'pro_exibe_dimensionamento' ] );
        $this->set( 'pro_pressoes_dimensionamento', $dados[ 'pro_pressoes_dimensionamento' ] );
        $this->set( 'pro_ativo', $dados[ 'pro_ativo' ] );

        $this->where( 'pro_id', $dados[ 'pro_id' ] );

        $this->update();
    }

    function checkSlug( $slug, $id )
    {
        $q = $this->query( 'SELECT * FROM '.$this->table.' WHERE pro_slug = "'.$this->escapeLikeString( $slug ).'"'.($id==''?'':' and pro_id !='.$id ));

        return $q->getResult();
    }

    function getTotal()
    {
        return $this->countAllResults();
    }

}