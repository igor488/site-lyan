<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class FAQ extends BaseController {

    public function __construct() {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
    }

	public function index(){

        isLoggedIn();

        $FAQModel = new \App\Models\FAQModel();

        $data = [
            'faq' => $FAQModel->listar()
        ];

		return View('admin/faq', $data);
    }

    public function formularioNova(){

        isLoggedIn();

        $data = [
            'acao' => 'cadastrar'
        ];

		return View('admin/faq-form', $data);
    }

    public function formularioEditar($id){

        isLoggedIn();

        $FAQModel = new \App\Models\FAQModel();

        $data = [
            'acao' => 'atualizar',
            'faq' => $FAQModel->find($id)
        ];

		return View('admin/faq-form', $data);
    }

    public function cadastrar(){

        isLoggedIn();
        
        $post = $this->request->getPost();
        
        $ret = [];
        
        if(empty($post['faq_titulo'])) {
            $ret = [
                'status' => false,
                'message'=>'O título deve ser preenchido'
            ];
        } else {
            
            $save['faq_titulo'] = $post['faq_titulo'];
            $save['faq_ordem'] = $post['faq_ordem'];
            $save['faq_texto'] = $post['faq_texto'];
    
            $FAQModel = new \App\Models\FAQModel();
            $resultSave = $FAQModel->save($save);
            $idFAQ = $FAQModel->insertID();

            if($resultSave){
                $ret = [
                    'status' => true,
                    'message' => 'Dados salvos com sucesso'
                ];
                addLog(['log_descricao' => 'FAQ cadastrada: id='.$idFAQ.', titulo='.$save['faq_titulo']]);
            } else {
                $ret = [
                    'status' => false,
                    'message' => 'Erro ao cadastrar FAQ'
                ];
            }

        }

        return $this->response->setJSON($ret);
    }

    public function atualizar(){

        isLoggedIn();

        $post = $this->request->getPost();
        
        $ret = [];
        
        if(empty($post['faq_titulo'])) {
            $ret = [
                'status' => false,
                'message'=>'O título deve ser preenchido'
            ];
        } else if(empty($post['faq_id'])) {
            $ret = [
                'status' => false,
                'message'=>'O id da FAQ deve ser fornecido'
            ];
        } else {
            
            $idFAQ = $post['faq_id'];
            $save['faq_titulo'] = $post['faq_titulo'];
            $save['faq_ordem'] = $post['faq_ordem'];
            $save['faq_texto'] = $post['faq_texto'];
    
            $FAQModel = new \App\Models\FAQModel();
            $resultAtualizar = $FAQModel->atualizar($idFAQ, $save);
            
            if($resultAtualizar){
                $ret = [
                    'status' => true,
                    'message' => 'Dados salvos com sucesso'
                ];
                addLog(['log_descricao' => 'FAQ atualizada: id='.$idFAQ.', titulo='.$save['faq_titulo']]);
            } else {
                $ret = [
                    'status' => false,
                    'message' => 'Erro ao atualizar FAQ'
                ];
            }

        }

        return $this->response->setJSON($ret);

    }

    public function deletar($id){

        isLoggedIn();

        $ret = [];

        if(empty($id)){
            $ret = [
                'status' => false,
                'message' => 'O id deve ser fornecido'
            ];
        } else {

            $FAQModel = new \App\Models\FAQModel();

            $faq = $FAQModel->getById($id);

            $resultDelete = $FAQModel->delete($id);
            
            if($resultDelete){
                $ret = [
                    'status' => true,
                    'message' => 'FAQ excluída com sucesso'
                ];
                addLog(['log_descricao' => 'Excluiu FAQ: id='.$id.', titulo='.$faq->faq_titulo]);
            } else {
                $ret = [
                    'status' => false,
                    'message' => 'Erro ao excluir FAQ'
                ];
            }

        }

        return $this->response->setJSON($ret);

    }

}