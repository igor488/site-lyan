<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class TreinamentosInscricoes extends BaseController
{
    public function __construct()
    {
        helper( [ 'login', 'logs' ] );
    }

    public function listar( $id=null )
    {
        isLoggedIn();

        if( empty( $id ) || !is_numeric( $id ) )
        {
            redirect( base_url( 'admin/treinamentos' ) );
        }

        $DBTreinamentos = new \App\Models\TreinamentosModel();
        $DBTreinamentosInscricoes = new \App\Models\TreinamentosInscricoesModel();
        $treinamento = $DBTreinamentos->getById( $id );
        $inscricoes = $DBTreinamentosInscricoes->listarDados($id);

        $data[ 'tre_id' ] = $treinamento->tre_id;
        $data[ 'tre_titulo' ] = $treinamento->tre_titulo;

        $data[ 'inscricoes' ] = $inscricoes;

        return View('admin/treinamentos-inscricoes', $data);
    }

    public function deletar( $id )
    {
        $DBTreinamentosIncricoes = new \App\Models\TreinamentosInscricoesModel();

        $ret = [];
        $err = false;

        if( empty( $id ) )
        {
            $err[ 'id' ] = 'ID não encontrado.';
        }

        if( !empty( $err ) )
        {
            $ret = [ 'status'=>false, 'message'=>'Erro ao excluir dados', 'errors'=>$err ];
        }
        else
        {
            $DBTreinamentosIncricoes->delete( $id );

            $ret = [ 'status'=>true, 'message'=>'Dados excluídos com sucesso', 'errors'=>'' ];
        }

        return $this->response->setJSON( $ret );
    }

}
