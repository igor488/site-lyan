<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use DateTime;

class Novidades extends BaseController {

	private $novidadesModel;

	public function __construct(){
		$this->novidadesModel = new \App\Models\NovidadesModel();
	}

	public function index()
	{
		$data = [
			'novidades' => $this->novidadesModel->listarNovidadesSite()
		];

		return view('site/novidades-lista', $data);
	}

	public function exibeNovidade($slug)
	{

		$novidade = $this->novidadesModel->getNovidadeBySlug($slug);

		if(count($novidade)==0){
			throw PageNotFoundException::forPageNotFound();
		}

		$data = [
			'novidade' => array_shift($novidade)
		];

		//Corrige a data
		$dataNovidade = $data['novidade']->nov_data_inserido;
		
		$dataObj = DateTime::createFromFormat('Y-m-d H:i:s', $dataNovidade);

		$data['novidade']->nov_data_inserido = $dataObj->format('d/m/Y H:i');

		return view('site/novidades-exibe', $data);
	}

}