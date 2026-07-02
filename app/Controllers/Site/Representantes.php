<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;

class Representantes extends BaseController {

	public function index($tipo = 'assistencias') {

		$representantesModel = new \App\Models\RepresentantesModel();

		$assistencias = [];
		$vendedores = [];

		$floatNowTime = floatval(date('G')) + floatval(date('i')) / 60;

		/*
		$closeTime = (date('w') == 5 ? 16.5 : 17.5);

		if(in_array(date('w'), [0,6]) or $floatNowTime < 8 or $floatNowTime > $closeTime){
			$libera_infos = true;
		} else {
			$libera_infos = false;
		}
		*/

		$libera_infos = true;

		$data = [
			'libera_infos' => $libera_infos,
			'tipo_pagina' => $tipo
		];

		if($tipo == 'assistencias'){
			$assistencias = $representantesModel->listarDadosSite('Assistência');
			$data['tipos']['Assistências'] = $assistencias;
		}

		if($tipo == 'vendedores') {
			$vendedores = $representantesModel->listarDadosSite('Vendedor');
			$data['tipos']['Vendedores'] = $vendedores;
		}

		return view('site/representantes', $data);

	}

	public function buscar_assistencias(){

		$post = $this->request->getPost();

		$cep = htmlspecialchars(trim($post['cep'] ?? null));
		$latitude = htmlspecialchars(trim($post['latitude'] ?? null));
		$longitude = htmlspecialchars(trim($post['longitude'] ?? null));

		$cep = preg_replace('/([^0-9]+)/i', '', $cep);
		$latitude = preg_replace('/([^0-9\.\-]+)/i', '', $latitude);
		$longitude = preg_replace('/([^0-9\.\-]+)/i', '', $longitude);

		if(empty($cep) or !is_numeric($cep) or strlen($cep)==0){
			return $this->response->setJSON([
				'status' => false,
				'msg' => 'CEP inválido'
			]);
		}

		if(
			empty($latitude) or !is_numeric($latitude) or strlen($latitude)==0
			or
			empty($longitude) or !is_numeric($longitude) or strlen($longitude)==0
		){
			//Log erro
			$request = \Config\Services::request();
			$ip = htmlspecialchars($request->getIPAddress());
			$navegador = htmlspecialchars($request->getUserAgent());
			$payload = 'CEP: '.$cep.' | Lat: '.$latitude.' | Long:'.$longitude;
			log_message('error', '[Erro consulta CEP] [IP:'.$ip.'] '.$payload.' ['.$navegador.']');

			return $this->response->setJSON([
				'status' => false,
				'msg' => 'Coordenadas inválidas'
			]);
		}

		$representantesModel = new \App\Models\RepresentantesModel();
		$listaGeolocalizacoes = $representantesModel->listaGeolocalizacoes();

		$maisProxima = null;

		foreach($listaGeolocalizacoes as $assistencia){
			$dist = $this->distance($latitude, $longitude, $assistencia->arr_geo_latitude, $assistencia->arr_geo_longitude);
			if($maisProxima == null || $dist < $maisProxima->distancia){
				$assistencia->distancia = $dist;
				$maisProxima = $assistencia;
			}
		}

		if($maisProxima == null){
			return $this->response->setJSON([
				'status' => false,
				'msg' => 'Assistência mais próxima não encontrada.'
			]);
		}

		return $this->response->setJSON([
			'status' => true,
			'message' => null,
			'result' => [
				/*
				'usuario' => [
					'cep' => $cep,
					'latitude' => $latitude,
					'longitude' => $longitude,
				],
				*/
				'assistencia' => [
					'id' => $maisProxima->arr_id,
					'latitude' => $maisProxima->arr_geo_latitude,
					'longitude' => $maisProxima->arr_geo_longitude,
				]
			]
		]);

	}

	private function distance($lat1, $lon1, $lat2, $lon2) {
		if(($lat1 == $lat2) && ($lon1 == $lon2)) {
		  	return 0;
		} else {
			$theta = $lon1 - $lon2;

			$dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
			$dist = acos($dist);
			$dist = rad2deg($dist);

			$res = $dist * 60 * 1.1515 * 1.609344;

			return $res;
		}
	}

	public function contatos(){

		$post = $this->request->getPost();

		$arr_id = htmlspecialchars(trim($post['arr_id'] ?? null));
		
		$nome = htmlspecialchars(trim($post['nome'] ?? null));
		$email = htmlspecialchars(trim($post['email'] ?? null));
		$telefone = htmlspecialchars(trim($post['telefone'] ?? null));

		if(empty($arr_id) or !is_numeric($arr_id)){
			return $this->response->setJSON([
				'status' => false,
				'msg' => 'Dados inválidos'
			]);
		}

		if(empty($nome) or strlen($nome) > 200){
			return $this->response->setJSON([
				'status' => false,
				'msg' => 'Nome inválido'
			]);
		}

		if(
			(empty($email) and empty($telefone))
			or
			(strlen($email) > 200 or strlen($telefone) > 200)
		){
			return $this->response->setJSON([
				'status' => false,
				'msg' => 'E-mail ou telefone inválido'
			]);
		}

		$representantesModel = new \App\Models\RepresentantesModel();
		$assistencia = $representantesModel->getContatos($arr_id);

		if(!$assistencia){
			return $this->response->setJSON([
				'status' => false,
				'message' => 'ID inválido'
			]);
		}

		$listaContatos = json_decode($assistencia->contatos, true);
		$contatos = [];

		foreach(['Telefone','Celular','WhatsApp','E-mail'] as $tipoContato){
            
			if(isset($listaContatos[$tipoContato])){

				foreach($listaContatos[$tipoContato] as $contato){

					if($tipoContato == 'Telefone' or $tipoContato == 'Celular'){
						$link = 'tel:+55'.preg_replace('/([^0-9])+/','',$contato);
					} else if($tipoContato == 'WhatsApp'){
						$link = 'https://api.whatsapp.com/send?phone=55'.preg_replace('/([^0-9])+/','',$contato).'&text=Contato%20via%20site%20Bombas%20Rowa';
					} else if($tipoContato == 'E-mail'){
						$link = 'mailto:'.$contato.'?cc=sac@bombasrowa.com.br&subject=Solicita%C3%A7%C3%A3o%20de%20contato%20-%20Assist%C3%AAncia%20t%C3%A9cnica';
					}

					$contatos[] = [
						'tipo' => $tipoContato,
						'texto' => $contato,
						'link' => $link
					];

				}

			}

		}

		$assistencia->contatos = $contatos;

		//Log
		$representantesLogModel = new \App\Models\RepresentantesLogModel();
		$representantesLogModel->save([
			'avlog_av' => $arr_id,
			'avlog_tipo' => 'Consulta',
			'avlog_nome' => empty($nome) ? null : $nome,
			'avlog_email' => empty($email) ? null : $email,
			'avlog_telefone' => empty($telefone) ? null : $telefone,
			'avlog_ip' => htmlspecialchars(\Config\Services::request()->getIPAddress()),
			'avlog_navegador' => htmlspecialchars(\Config\Services::request()->getUserAgent())
		]);

		$insert_id = $representantesLogModel->insertID();

		return $this->response->setJSON([
			'status' => true,
			'message' => null,
			'ref_id' => $insert_id,
			'infos' => $assistencia
		]);

	}

	public function click(){

		$post = $this->request->getPost();

		$avlog_id_ref = htmlspecialchars(trim($post['ref_id'] ?? null));
		$avlog_tipo = htmlspecialchars(trim($post['type'] ?? null));
		
		$title = htmlspecialchars(trim($post['title'] ?? null));
		$text = htmlspecialchars(trim($post['text'] ?? null));
		$link = htmlspecialchars(trim($post['link'] ?? null));

		//Log
		$representantesLogModel = new \App\Models\RepresentantesLogModel();
		$representantesLogModel->save([
			'avlog_id_ref' => $avlog_id_ref,
			'avlog_tipo' => $avlog_tipo,
			'avlog_payload' => json_encode([
				'title' => $title,
				'text' => $text,
				'link' => $link
			]),
			'avlog_ip' => htmlspecialchars(\Config\Services::request()->getIPAddress()),
			'avlog_navegador' => htmlspecialchars(\Config\Services::request()->getUserAgent())
		]);

		return $this->response->setJSON([]);

	}

}