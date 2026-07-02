<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Lojistas extends BaseController {

    protected $request;

    public function __construct() {
        $this->request = \Config\Services::request();
        helper( [ 'login', 'logs' ] );
        isLoggedIn();
    }

	public function listar() {
		$lojistasModel = new \App\Models\LojistasModel();
		$data['lojistas'] = $lojistasModel->listarDados();
		return View('admin/lojistas', $data);
	}

    private function _generateUuidV4() {
        $data = random_bytes(16);

        // Set version to 0100 (UUID v4)
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        
        // Set bits 6-7 to 10 (variant)
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

	public function formularioNovo() {
        $listaCidades = (new \App\Models\CidadesModel())->listarDados();
		return View('admin/lojistas-form', [ 'acao'=>'cadastrar', 'db_cidades' => $listaCidades ]);
	}

    private function _generateIframeCode($type, $token){
        $url = base_url('/plugin-lojistas-rowa/'.$type.'/');
        return "<iframe src=\"{$url}?t=$token\" width=\"500\" height=\"450\" seamless=\"seamless\" scrolling=\"yes\" frameBorder=\"0\" allowFullScreen allow=\"autoplay\"></iframe>";
    }

	public function formularioEditar($id) {
		
        $lojistasModel = new \App\Models\LojistasModel();
        
        $form = $lojistasModel->getById($id);

        $codigos = [
            'dimensionamento' => $this->_generateIframeCode('dimensionamento', $form->loj_token),
            'catalogo' => $this->_generateIframeCode('catalogo', $form->loj_token),
            'produtos' => $this->_generateIframeCode('produtos', $form->loj_token)
        ];

        $listaCidades = (new \App\Models\CidadesModel())->listarDados();

		return View('admin/lojistas-form', [
            'acao' => 'atualizar',
            'db_cidades' => $listaCidades,
            'codigos' => $codigos,
            'form' => $form,
            'id' => $id
        ]);

	}

	public function cadastrar() {

        $lojistasModel = new \App\Models\LojistasModel();

        $post = $this->request->getPost();

        if(empty($post['loj_nome_fantasia'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erro: Nome fantasia em branco.',
                'errors' => ''
            ]);
        }

        $save['loj_token'] = $this->_generateUuidV4();

        $save['loj_nome_fantasia'] = trim($post['loj_nome_fantasia']);
        $save['loj_razao_social'] = trim($post['loj_razao_social']);
        $save['loj_cnpj'] = trim($post['loj_cnpj']);
        $save['loj_email'] = trim($post['loj_email']);
        $save['loj_whatsapp'] = trim($post['loj_whatsapp']);
        $save['loj_auth_url'] = trim($post['loj_auth_url']);
        $save['loj_id_cidade'] = trim($post['loj_id_cidade']);

        $save['loj_auth_dimensionamento'] = isset($post['loj_auth_dimensionamento']);
        $save['loj_auth_catalogo'] = isset($post['loj_auth_catalogo']);
        $save['loj_auth_produtos'] = isset($post['loj_auth_produtos']);
        
        $save['loj_observacoes'] = trim($post['loj_observacoes']);

        $lojistasModel->save($save);

        $inserted_id = $lojistasModel->insertID();

        addLog(['log_descricao'=>'Lojista cadastrado: id='.$inserted_id.', nome='.$save['loj_nome_fantasia']]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Dados salvos com sucesso',
            'errors' => ''
        ]);

	}

	public function atualizar() {

        $lojistasModel = new \App\Models\LojistasModel();

        $post = $this->request->getPost();

        if(empty($post['id'])){
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erro: ID não fornecido.',
                'errors' => ''
            ]);
        }

        if(empty($post['loj_nome_fantasia'])){
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erro: Nome fantasia em branco.',
                'errors' => ''
            ]);
        }

        $save['loj_nome_fantasia'] = trim($post['loj_nome_fantasia']);
        $save['loj_razao_social'] = trim($post['loj_razao_social']);
        $save['loj_cnpj'] = trim($post['loj_cnpj']);
        $save['loj_email'] = trim($post['loj_email']);
        $save['loj_whatsapp'] = trim($post['loj_whatsapp']);
        $save['loj_auth_url'] = trim($post['loj_auth_url']);
        $save['loj_id_cidade'] = trim($post['loj_id_cidade']);

        $save['loj_auth_dimensionamento'] = isset($post['loj_auth_dimensionamento']);
        $save['loj_auth_catalogo'] = isset($post['loj_auth_catalogo']);
        $save['loj_auth_produtos'] = isset($post['loj_auth_produtos']);
        
        $save['loj_observacoes'] = trim($post['loj_observacoes']);

        $lojistasModel->update($post['id'], $save);

        addLog(['log_descricao' => 'Lojista atualizado: id='.$post['id'].', nome='.$save['loj_nome_fantasia']]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Dados alterados com sucesso',
            'errors' => ''
        ]);

	}

    public function deletar($id) {

        $lojistasModel = new \App\Models\LojistasModel();

        if(empty($id)){
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erro: id não fornecido.',
                'errors' => ''
            ]);
        }

        $old = $lojistasModel->getById($id);
        
        if(!$lojistasModel->delete($id)){
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Erro: erro ao excluir lojista do banco de dados.',
                'errors' => ''
            ]);
        }

        addLog([ 'log_descricao' => 'Lojista excluído: id='.$id.', nome='.$old->loj_nome_fantasia ] );

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Lojista excluído com sucesso.',
            'errors' => ''
        ]);

    }

}