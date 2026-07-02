<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class Dimensionamento extends BaseController {

    public function index() {
        return view('site/dimensionamento');
    }

    public function contato() {

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');

        $validation = \Config\Services::validation();
        $request = \Config\Services::request();
        $dimensionamentosModel = new \App\Models\DimensionamentosModel();

        $return = [
                    'status' => 1,
                    'msg'    => 'Solicitação enviada! Obrigado.',
                    'error'  => ''
                  ];

        $validation->setRules([
            'nome' => ['label' => 'Nome', 'rules' => 'permit_empty|string|max_length[200]'],
            'email' => ['label' => 'E-mail', 'rules' => 'required|valid_email|max_length[200]'],
            'telefone' => ['label' => 'Telefone', 'rules' => 'permit_empty|alpha_numeric_punct|max_length[200]'],
            'info' => ['label' => 'Informações', 'rules' => 'required|valid_json']
        ]);

        if( !$validation->withRequest($this->request)->run() )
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

            $jsonDim = json_decode($request->getVar( 'info' ), true);

            $origem = isset($jsonDim['origem']) ? 'Aplicativo' : 'Site';

            //Add ao DB
            $dimensionamento[ 'cdim_nome' ]      = htmlspecialchars($request->getVar( 'nome' ));
            $dimensionamento[ 'cdim_email' ]     = htmlspecialchars($request->getVar( 'email' ));
            $dimensionamento[ 'cdim_telefone' ]  = htmlspecialchars($request->getVar( 'telefone' ));
            $dimensionamento[ 'cdim_infos' ]     = $request->getVar( 'info' );
            $dimensionamento[ 'cdim_ip' ]        = htmlspecialchars($request->getIPAddress());
            $dimensionamento[ 'cdim_navegador' ] = htmlspecialchars($request->getUserAgent());
            $dimensionamento[ 'cdim_origem' ]    = $origem;

            $saveDb = $dimensionamentosModel->save( $dimensionamento );

            if( !$saveDb )
            {
                $return = [
                    'status' => 0,
                    'msg'    => 'Erro ao efetivar a solicitação. Entre em contato pelo telefone comercial.',
                    'error'  => ''
                ];
            }

            /* Template do e-mail */

            $hr = '<hr style="margin: 10px 0 10px 0;">';

            $emailBody  = '<html>';

            $emailBody  = '<head>';
            $emailBody  = '<meta charset="utf-8">';
            $emailBody  = '</head>';
            
            $emailBody .= '<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 14px;">';

            $emailBody .= '<h2 style="margin-bottom: 15px;">Solicitação de contato - Dimensionamento - '.$origem.'</h2>';

            $emailBody .= '<strong>Nome: </strong>'.$request->getVar( 'nome' );
            $emailBody .= '<br><strong>E-mail: </strong>'.$request->getVar( 'email' );
            $emailBody .= '<br><strong>Telefone: </strong>'.$request->getVar( 'telefone' );
            
            $emailBody .= '<br><strong>Vazão: </strong>'.$jsonDim['vazaoTotal'];

            $emailBody .= $hr;

            $quantidades = $jsonDim['quantidades'];

            $emailBody .= '<ul>';

            $emailBody .= '<li><strong>Banheiro com lavatório (lavabo): </strong>'.$quantidades['banheiro_lavabo'].'</li>';
            $emailBody .= '<li><strong>Banheiro (com chuveiro): </strong>'.$quantidades['banheiro_chuveiro'].'</li>';
            $emailBody .= '<li><strong>Banheiro com ducha panelão: </strong>'.$quantidades['banheiro_ducha_panelao'].'</li>';
            $emailBody .= '<li><strong>Torneira de cozinha: </strong>'.$quantidades['torneira_cozinha'].'</li>';
            $emailBody .= '<li><strong>Máquina de Lavar Louça: </strong>'.$quantidades['maquina_lava_louca'].'</li>';
            $emailBody .= '<li><strong>Máquina de Lavar Roupa: </strong>'.$quantidades['maquina_lavar_roupa'].'</li>';

            $emailBody .= '</ul>';

            $emailBody .= $hr;

            if(isset($jsonDim['resultado'])){
                foreach($jsonDim['resultado'] as $pressao){
                    $emailBody .= '<div><strong>'.$pressao['titulo'].'</strong></div>';
                    $emailBody .= '<ul>';
                    foreach($pressao['produtos'] as $produto){
                        $emailBody .= '<li>'.$produto['produto'].'</li>';
                    }
                    $emailBody .= '</ul>';
                }
            }

            if(isset($jsonDim['msg'])){
                $emailBody .= '<div><strong>Resultado</strong></div>';
                $emailBody .= strip_tags(str_replace('<br>',' ',$jsonDim['msg']));
            }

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

                //$mail->addAddress( 'vendas@bombasrowa.com.br' );

                $mail->addAddress( 'marketing@bombasrowa.com.br' );

                $mail->isHTML( true );
                $mail->Subject = 'Solicitação de contato - Dimensionamento - '.$origem;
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
        }

        return json_encode( $return );
    }

    public function envioDimensionamento() {

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST');

        $validation = \Config\Services::validation();
        $request = \Config\Services::request();

        $return = [
                    'status' => 1,
                    'msg'    => 'E-mail enviado com sucesso!',
                    'error'  => ''
                  ];

        $validation->setRules([
            'email' => ['label' => 'E-mail', 'rules' => 'required|valid_email|max_length[200]'],
            'info' => ['label' => 'Informações', 'rules' => 'required|valid_json']
        ]);

        if( !$validation->withRequest($this->request)->run() )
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
            /* Template do e-mail */

            $hr = '<hr style="margin: 10px 0 10px 0;">';

            $jsonDim = json_decode($request->getVar( 'info' ), true);

            $envioEmailMimosa = false;

            if(isset($jsonDim['origem'])){
                
                if(strpos(strtolower($jsonDim['origem']), 'mimosa') !== false){
                    $origem = 'Dimensionamento Casa Mimosa';
                    $envioEmailMimosa = true;
                } else {
                    $origem = 'Aplicativo';
                }

            } else {
                $origem = 'Site';    
            }

            $emailBody  = '<html>';

            $emailBody  = '<head>';
            $emailBody  = '<meta charset="utf-8">';
            $emailBody  = '</head>';
            
            $emailBody .= '<body style="font-family: Verdana, Arial, Helvetica, sans-serif; font-size: 14px;">';

            $emailBody .= '<h2 style="margin-bottom: 15px;">Dimensionamento via '.$origem.'</h2>';

            $emailBody .= '<br><strong>E-mail: </strong>'.$request->getVar( 'email' );

            $emailBody .= $hr;

            $emailBody .= '<br><strong>Vazão: </strong>'.$jsonDim['vazaoInicial'];

            $emailBody .= $hr;

            $quantidades = $jsonDim['quantidades'];

            $emailBody .= '<ul>';

            $emailBody .= '<li><strong>Banheiro com lavatório (lavabo): </strong>'.$quantidades['banheiro_lavabo'].'</li>';
            $emailBody .= '<li><strong>Banheiro (com chuveiro): </strong>'.$quantidades['banheiro_chuveiro'].'</li>';
            $emailBody .= '<li><strong>Banheiro com ducha panelão: </strong>'.$quantidades['banheiro_ducha_panelao'].'</li>';
            $emailBody .= '<li><strong>Torneira de cozinha: </strong>'.$quantidades['torneira_cozinha'].'</li>';
            $emailBody .= '<li><strong>Máquina de Lavar Louça: </strong>'.$quantidades['maquina_lava_louca'].'</li>';
            $emailBody .= '<li><strong>Máquina de Lavar Roupa: </strong>'.$quantidades['maquina_lavar_roupa'].'</li>';

            $emailBody .= '</ul>';

            $emailBody .= $hr;

            if(isset($jsonDim['resultado'])){
                foreach($jsonDim['resultado'] as $pressao){
                    $emailBody .= '<div><strong>'.$pressao['titulo'].'</strong></div>';
                    $emailBody .= '<ul>';
                    foreach($pressao['produtos'] as $produto){
                        $emailBody .= '<li><a href="'.$produto['link'].'">'.$produto['produto'].'</a></li>';
                    }
                    $emailBody .= '</ul>';
                }
            }

            if(isset($jsonDim['msg'])){
                $emailBody .= '<div><strong>Resultado</strong></div>';
                $emailBody .= strip_tags(str_replace('<br>',' ',$jsonDim['msg']));
            }

            $emailBody .= $hr;

            $emailBody .= '<br><strong>Data do dimensionamento: </strong>'.date('d/m/Y H:i:s');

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

                $mail->setFrom( 'informativo@bombasrowa.com.br', 'Bombas Rowa' );

                $mail->addAddress(htmlspecialchars($request->getVar( 'email' )));
                $mail->addBCC( 'assistenciatecnica@bombasrowa.bom.br' );

                if($envioEmailMimosa == true){
                    $mail->addBCC( 'vendas@casamimosa.com.br' );
                }

                $mail->isHTML( true );
                $mail->Subject = 'Dimensionamento - Bombas Rowa - '.$origem;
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
        }

        return json_encode( $return );
    }

    public function calculo() {

        $validation = \Config\Services::validation();

        $ruleQuantidades = 'required|integer|is_natural|greater_than_equal_to[0]|less_than_equal_to[100]';

        $validation->setRules([
            'uso' => 'required|in_list[residencial,corporativo]',
            'qtd_banheiro_lavabo' => $ruleQuantidades,
            'qtd_banheiro_chuveiro' => $ruleQuantidades,
            'qtd_banheiro_ducha_panelao' => $ruleQuantidades,
            'qtd_torneira_cozinha' => $ruleQuantidades,
            'qtd_maquina_lava_louca' => $ruleQuantidades,
            'qtd_maquina_lavar_roupa' => $ruleQuantidades
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            $erros = $validation->getErrors();
            return json_encode([
                'status' => 0,
                'msg' => 'Erro ao validar dados: ' . implode('<br>', $erros)
            ]);
        }

        $request = \Config\Services::request();

        $uso = $request->getVar('uso');

        $vazaoTotal = $request->getVar('qtd_banheiro_lavabo') * 300
            + $request->getVar('qtd_banheiro_chuveiro') * 900
            + $request->getVar('qtd_banheiro_ducha_panelao') * 2000
            + $request->getVar('qtd_torneira_cozinha') * 300
            + $request->getVar('qtd_maquina_lava_louca') * 300
            + $request->getVar('qtd_maquina_lavar_roupa') * 300;

        if ($vazaoTotal == 0) {
            return json_encode([
                'status' => 0,
                'msg' => 'A vazão deve ser maior que zero!'
            ]);
        }

        $vazaoTotalInicial = $vazaoTotal;

        if ($uso == 'residencial') {
            $vazaoTotal *= 0.5;
        } else if ($uso == 'corporativo') {
            $vazaoTotal *= 0.7;
        } else {
            return json_encode([
                'status' => 0,
                'msg' => 'O tipo uso fornecido não é aceito!'
            ]);
        }

        $result = [
            'status' => 1,
            'vazaoTotal' => $vazaoTotalInicial.'L/h | '.$vazaoTotal.' L/h',
            'vazaoInicial' => $vazaoTotalInicial.'L/h',
            'totalProdutos' => 0,
            'quantidades' => [
                'banheiro_lavabo' => $request->getVar('qtd_banheiro_lavabo'),
                'banheiro_chuveiro' => $request->getVar('qtd_banheiro_chuveiro'),
                'banheiro_ducha_panelao' => $request->getVar('qtd_banheiro_ducha_panelao'),
                'torneira_cozinha' => $request->getVar('qtd_torneira_cozinha'),
                'maquina_lava_louca' => $request->getVar('qtd_maquina_lava_louca'),
                'maquina_lavar_roupa' => $request->getVar('qtd_maquina_lavar_roupa'),
            ],
            'resultado' => [
                /*
                'pressaoMedia' => [
                    'titulo' => 'Pressão Média',
                    'produtos' => []
                ],
                */
                'pressaoAlta' => [
                    'titulo' => 'Pressão Alta',
                    'produtos' => []
                ],
                'pressaoMuitoAlta' => [
                    'titulo' => 'Pressão Muito Alta',
                    'produtos' => []
                ],
            ]
        ];

        if ($vazaoTotal > 20000) {
            $result['status'] = 2;
            $result['msg'] = textoSite(4);
            unset($result['totalProdutos']);
            unset($result['resultado']);

            return json_encode($result);
        }

        $produtosModel = new \App\Models\ProdutosModel();

        $produtos = [];

        $produtosList = $produtosModel->getAllJSONDimensionamento();

        foreach($produtosList as $prod){

            $json = json_decode($prod->pro_pressoes_dimensionamento, true);
            
            //$pressaoMedia = null;
            $pressaoAlta = null;
            $pressaoMuitoAlta = null;

            /*
            if($json['pressao_media']['min']!==null && $json['pressao_media']['max']!==null){
                $pressaoMedia = ['min' => $json['pressao_media']['min'], 'max' => $json['pressao_media']['max']];
            }
            */

            if($json['pressao_alta']['min']!==null && $json['pressao_alta']['max']!==null){
                $pressaoAlta = ['min' => $json['pressao_alta']['min'], 'max' => $json['pressao_alta']['max']];
            }

            if($json['pressao_muito_alta']['min']!==null && $json['pressao_muito_alta']['max']!==null){
                $pressaoMuitoAlta = ['min' => $json['pressao_muito_alta']['min'], 'max' => $json['pressao_muito_alta']['max']];
            }

            $produtos[] = [
                'nome' => $prod->pro_nome,
                //'pressaoMedia' => $pressaoMedia,
                'pressaoAlta' => $pressaoAlta,
                'pressaoMuitoAlta' => $pressaoMuitoAlta,
                'link' => base_url('/produtos/'.$prod->pro_slug)
            ];

        }
        
        foreach ($produtos as $produto) {
            //foreach (['pressaoMedia', 'pressaoAlta', 'pressaoMuitoAlta'] as $pressao) {
            foreach (['pressaoAlta', 'pressaoMuitoAlta'] as $pressao) {
                if (!is_null($produto[$pressao]) and $produto[$pressao]['min'] <= $vazaoTotal and $produto[$pressao]['max'] > $vazaoTotal) {
                    $result['resultado'][$pressao]['produtos'][] = [
                        'produto' => $produto['nome'],
                        'link' => $produto['link']
                    ];
                    $result['totalProdutos']++;
                }
            }
        }

        return json_encode($result);
    }

}
