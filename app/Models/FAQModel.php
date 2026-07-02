<?php

namespace App\Models;

use CodeIgniter\Model;

class FAQModel extends Model {

    protected $table = 'rowa_faq';
    protected $primaryKey = 'faq_id';

    protected $returnType = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['faq_titulo', 'faq_texto', 'faq_ordem'];

    function __construct() {
        parent::__construct();
    }

    function getById($id) {
        return $this->find($id);
    }

    function listar() {
        $this->orderBy('faq_ordem', 'ASC');
        return $this->get()->getResult();
    }

    function atualizar($id, $dados){
        $this->set('faq_titulo', $dados['faq_titulo']);
        $this->set('faq_ordem', $dados['faq_ordem']);
        $this->set('faq_texto', $dados['faq_texto']);
        $this->where('faq_id', $id);
        return $this->update();
    }

}