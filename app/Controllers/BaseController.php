<?php
namespace App\Controllers;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 *
 * @package CodeIgniter
 */

use CodeIgniter\Controller;

class BaseController extends Controller
{

	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend BaseController.
	 *
	 * @var array
	 */
	protected $helpers = ['texto_site_helper', 'menu_helper'];

	protected static $DBTextos = null;

	protected static $textosProxy = [];

	/**
	 * Constructor.
	 */
	public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);

		$this->initConstants();

		//--------------------------------------------------------------------
		// Preload any models, libraries, etc, here.
		//--------------------------------------------------------------------
		// E.g.:
		// $this->session = \Config\Services::session();
	}

	public function initConstants(){

		if(!defined('ENVIRONMENT_CACHE_HELPER')){
			define('ENVIRONMENT_CACHE_HELPER', (ENVIRONMENT=='development' ? '.'.uniqid() : ''));
		}

		if(!defined('GOOGLE_MAPS_API_KEY')){
			define('GOOGLE_MAPS_API_KEY', ENVIRONMENT=='development' ? getenv('api.googlemaps') : 'AIzaSyD_8cR_KXCPE_WRyfZWlxFPCnood2MDKV8');
		}
		
	}

	//Retorna se é uma requisição via ajax
	protected function verificaAjax(){
		return $this->request->isAJAX();
	}

	//Método que retorna os textos utilizados no site
	public static function textoSite($id = null){

		if(!is_numeric($id)){
			return '';
		}
		
		if(isset(\App\Controllers\BaseController::$textosProxy[$id])){
			return \App\Controllers\BaseController::$textosProxy[$id];
		}

		if(is_null(\App\Controllers\BaseController::$DBTextos)){
			$DBTextos = new \App\Models\TextosModel();
		}

		$txtObj = $DBTextos->getById($id);
		
		if(is_null($txtObj)){
			return '';
		}

		$txt = $txtObj->txt_valor;

		\App\Controllers\BaseController::$textosProxy[$id] = $txt;

		return $txt;
	}

	//Método que retorna as linhas
	public static function listaLinhas(){
		$linhasModel = new \App\Models\LinhasModel();
		return $linhasModel->listarLinhasMenu();
	}

}
