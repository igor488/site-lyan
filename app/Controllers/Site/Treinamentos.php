<?php

namespace App\Controllers\Site;
use App\Controllers\BaseController;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Treinamentos extends BaseController {

	public function index($open_only = null)
	{
        $treinamentosModel = new \App\Models\TreinamentosModel();
        
        $produtosRelacionados = $treinamentosModel->listarProdutosRelacionados();

        $produtosRelacionadosFinal = [];

        foreach($produtosRelacionados as $prod){
            $produtosRelacionadosFinal[$prod->tre_id][] = $prod;
        }

        //Café & Negócios | Rowa e ABRASIP
        if(!empty($open_only) and $open_only == 'cafeenegocios'){
            
            $data = [
                'open_only' => true,
                'tiposTreinamentos' => [
                    'Treinamentos' => [$treinamentosModel->getById(46)]
                ],
                'produtosRelacionados' => $produtosRelacionadosFinal
            ];

        //Pressurização, Conforto & Negócios | Rowa e ABRASIP
        } else if(!empty($open_only) and $open_only == 'pressurizacaoeconforto2025') {

            $data = [
                'open_only' => true,
                'tiposTreinamentos' => [
                    'Treinamentos' => [$treinamentosModel->getById(49)]
                ],
                'produtosRelacionados' => $produtosRelacionadosFinal
            ];

        //Demais
        } else {
            $data = [
                'open_only' => false,
                'tiposTreinamentos' => [
                    'Online' => $treinamentosModel->listarTreinamentosSite('Online'),
                    'Abertos ao público' => $treinamentosModel->listarTreinamentosSite('Aberto ao público'),
                    'Para assistências técnicas' => $treinamentosModel->listarTreinamentosSite('Para assistências técnicas')
                ],
                'produtosRelacionados' => $produtosRelacionadosFinal
            ];
        }

		return view('site/treinamentos', $data);
	}

	public function inscricao()
	{
		$validation = \Config\Services::validation();

        $return = [
                    'status' => 1,
                    'msg'    => textoSite(19),
                    'error'  => ''
                  ];

		$validation->setRules([
			'nome' => ['label' => 'Nome', 'rules' => 'required|string|max_length[200]'],
			'rg' => ['label' => 'RG', 'rules' => 'permit_empty|string|max_length[100]'],
			'email' => ['label' => 'E-mail', 'rules' => 'required|valid_email|max_length[200]'],
			'telefone' => ['label' => 'Telefone', 'rules' => 'required|alpha_numeric_punct|max_length[100]'],
			'empresa' => ['label' => 'Empresa', 'rules' => 'permit_empty|string|max_length[200]'],
			'cnpj' => ['label' => 'CNPJ', 'rules' => 'permit_empty|string|max_length[100]'],
			'treinamento_id' => ['label' => 'Treinamento', 'rules' => 'required|is_natural_no_zero']
		]);

		if( !$validation->withRequest( $this->request )->run() )
		{
            $erros = $validation->getErrors();
            $return = [
                'status' => 0,
                'msg'    => 'Erro ao validar dados: ' . implode( '<br>', $erros ),
                'error'  => ''
            ];
		}
		else
		{
			$DBTreinamentosInscricoes = new \App\Models\TreinamentosInscricoesModel();
			$request = \Config\Services::request();
			$post = $request->getPost();

			$save[ 'ins_id_treinamento' ] = $post[ 'treinamento_id' ];
			$save[ 'ins_nome' ] = $post[ 'nome' ];
			$save[ 'ins_rg' ] = $post[ 'rg' ];
			$save[ 'ins_telefone' ] = $post[ 'telefone' ];
			$save[ 'ins_email' ] = $post[ 'email' ];
			$save[ 'ins_empresa' ] = $post[ 'empresa' ];
			$save[ 'ins_empresa_cnpj' ] = $post[ 'cnpj' ];
			$save[ 'ins_ip' ] = $request->getIPAddress();
			$save[ 'ins_navegador' ] = $request->getUserAgent();

			$saveDb = $DBTreinamentosInscricoes->save( $save );

            if( !$saveDb )
            {
                $return = [
                    'status' => 0,
                    'msg'    => 'Erro ao efetivar a solicitação. Entre em contato pelo telefone comercial.',
                    'error'  => ''
                ];
            }

            //Treinamento
            $treinamentosModel = new \App\Models\TreinamentosModel();
            $treinamento = $treinamentosModel->getById($post[ 'treinamento_id' ]);

            /* E-mail interno */
            $hr = '<hr style="margin: 10px 0 10px 0;">';

            $emailBody  = '<html>';

            $emailBody  = '<head>';
            $emailBody  = '<meta charset="utf-8">';
            $emailBody  = '</head>';
            
            $emailBody .= '<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 14px;">';

            $emailBody .= '<h2 style="margin-bottom: 15px;">Inscrição para treinamento</h2>';

            $emailBody .= $hr;

            $emailBody .= '<strong>Treinamento: </strong>'.$treinamento->tre_titulo;
            $emailBody .= '<br><strong>Data: </strong>'.date('d/m/Y', strtotime($treinamento->tre_data));

            if(!empty($treinamento->tre_horas)){
                $emailBody .= '<br><strong>Hora: </strong>'.$treinamento->tre_horas;
            }
            
            if($treinamento->tre_duracao_horas < 1){
                $emailBody .= '<br><strong>Duração: </strong>'.number_format($treinamento->tre_duracao_horas / 60,0,',','.') .' min';
            } else {
                $emailBody .= '<br><strong>Duração: </strong>'.number_format($treinamento->tre_duracao_horas,0,',','.') . 'h';
            }

            $emailBody .= $hr;

            $emailBody .= '<strong>Nome: </strong>'.$post[ 'nome' ];
            $emailBody .= '<br><strong>RG: </strong>'.$post[ 'rg' ];
            $emailBody .= '<br><strong>Telefone: </strong>'.$post[ 'telefone' ];
            $emailBody .= '<br><strong>E-mail: </strong>'.$post[ 'email' ];
            $emailBody .= '<br><strong>Empresa: </strong>'.$post[ 'empresa' ];
            $emailBody .= '<br><strong>CNPJ: </strong>'.$post[ 'cnpj' ];
            
            $emailBody .= $hr;

            $emailBody .= '<strong>IP: </strong>'.$request->getIPAddress();
            $emailBody .= '<br><strong>Data: </strong>'.date('d/m/Y H:i:s');
            $emailBody .= '<br><strong>Navegador: </strong>'.$request->getUserAgent();

            $emailBody .= '</body>';
            $emailBody .= '</html>';

            /* Fim template */

            $mail = new PHPMailer( true );

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.office365.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'informativo@bombasrowa.com.br';
                $mail->Password   = 'qq2862Rj';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->CharSet    = 'utf-8';

                $mail->setFrom( 'informativo@bombasrowa.com.br', 'Site Bombas Rowa' );

                if(in_array($post['treinamento_id'], [46, 49])){
                    $mail->addAddress('marketing@bombasrowa.com.br');
                } else {
                    $mail->addAddress('tecsuporte@bombasrowa.com.br');
                }

                $mail->isHTML( true );
                $mail->Subject = 'Inscrição para o treinamento ID#'.$post[ 'treinamento_id' ].' "'.$treinamento->tre_titulo.'" de '.$treinamento->tre_data;
                $mail->Body    = $emailBody;

                $mail->send();
            }
            catch( Exception $e )
            {
                $return = [
                    'status' => 0,
                    'msg'    => 'Erro ao efetivar a solicitação. Entre em contato pelo telefone comercial.',
                    'error'  => $mail->ErrorInfo
                ];
            }
            //Fim e-mail interno

            /* E-mail externo - para o inscrito */
            $hr = '<hr style="margin: 10px 0 10px 0;">';

            $emailBody  = '<html>';

            $emailBody  = '<head>';
            $emailBody  = '<meta charset="utf-8">';
            $emailBody  = '</head>';
            
            $emailBody .= '<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 14px;">';

            //$emailBody .= '<h2 style="margin-bottom: 15px;">Inscrição para treinamento</h2>';

            //$emailBody .= $hr;

            $emailBody .= 'Olá, '.$post[ 'nome' ].'!<br><br>';

            $emailBody .= 'Recebemos sua inscrição para o treinamento <strong>'.$treinamento->tre_titulo.'</strong> e ela já está confirmada!<br>';
            $emailBody .= 'Entraremos em contato mais próximo ao evento para confirmar sua presença.<br><br>';
            $emailBody .= 'Esperamos por você!';

            //$emailBody .= $hr;

            //$emailBody .= '<strong>Treinamento: </strong>'.$treinamento->tre_titulo;
            //$emailBody .= '<br><strong>Data: </strong>'.date('d/m/Y', strtotime($treinamento->tre_data));

            /*
            if(!empty($treinamento->tre_horas)){
                $emailBody .= '<br><strong>Hora: </strong>'.$treinamento->tre_horas;
            }
            
            if($treinamento->tre_duracao_horas < 1){
                $emailBody .= '<br><strong>Duração: </strong>'.number_format($treinamento->tre_duracao_horas / 60,0,',','.') .' min';
            } else {
                $emailBody .= '<br><strong>Duração: </strong>'.number_format($treinamento->tre_duracao_horas,0,',','.') . 'h';
            }

            */

            $emailBody .= $hr;

            $emailBody .= '<strong>Dados da inscrição:</strong><br>';

            $emailBody .= '<strong>Nome: </strong>'.$post[ 'nome' ];
            $emailBody .= '<br><strong>RG: </strong>'.$post[ 'rg' ];
            $emailBody .= '<br><strong>Telefone: </strong>'.$post[ 'telefone' ];
            $emailBody .= '<br><strong>E-mail: </strong>'.$post[ 'email' ];
            $emailBody .= '<br><strong>Empresa: </strong>'.$post[ 'empresa' ];
            $emailBody .= '<br><strong>CNPJ: </strong>'.$post[ 'cnpj' ];
            
            $emailBody .= $hr;
            
            $emailBody .= '<strong>IP: </strong>'.$request->getIPAddress();
            $emailBody .= '<br><strong>Data da inscrição: </strong>'.date('d/m/Y H:i:s');
            //$emailBody .= '<br><strong>Navegador: </strong>'.$request->getUserAgent();

            $emailBody .= '<br><br>';

            $emailBody .= '<img alt="Bombas ROWA" src="https://www.bombasrowa.com.br/static/images/logos/logo-rowa-165-95.jpg">';

            $emailBody .= '</body>';
            $emailBody .= '</html>';

            /* Fim template */

            $mail = new PHPMailer( true );

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.office365.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'informativo@bombasrowa.com.br';
                $mail->Password   = 'qq2862Rj';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;
                $mail->CharSet    = 'utf-8';

                $mail->setFrom( 'informativo@bombasrowa.com.br', 'Site Bombas Rowa' );

                $mail->addAddress( $post[ 'email' ] );

                $mail->isHTML( true );
                $mail->Subject = 'Sua inscrição foi confirmada!'; //'Inscrição para o treinamento ID#'.$post[ 'treinamento_id' ].' "'.$treinamento->tre_titulo.'" de '.$treinamento->tre_data;
                $mail->Body    = $emailBody;

                $mail->send();
            }
            catch( Exception $e )
            {
                $return = [
                    'status' => 0,
                    'msg'    => 'Erro a enviar e-mail de confirmação. Entre em contato pelo telefone comercial.',
                    'error'  => $mail->ErrorInfo
                ];
            }

		}

		return json_encode($return);
	}

}