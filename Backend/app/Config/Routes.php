<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override(function(){
    $this->response->setStatusCode(404);
    $erros = new \App\Controllers\Site\Erros();
    $erros->initConstants();
    $erros->erro_404();
});
$routes->setAutoRoute(false);

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
define('BASE_URL_NEW', 'https://www.rowa.com.br');

//Redirects
$routes->get('/downloads/produtos/617/Guia - Control Press.pdf', function(){ return redirect()->to(base_url('/produtos/control-press')); });

function rowaRedir($url){
    return function() use ($url) {
        return redirect()->to($url, 301);
    };
}

//Site
//$routes->get('/', 'Site\Home::index');
$routes->get('/', rowaRedir(BASE_URL_NEW));

//$routes->get('/robots.txt', 'Site\Home::robots');
$routes->get('/robots.txt', rowaRedir(BASE_URL_NEW.'/robots.txt'));

//$routes->get('/sitemap.xml', 'Site\Home::sitemap');
$routes->get('/sitemap.txt', rowaRedir(BASE_URL_NEW.'/sitemap.txt'));

$routes->get('/politica-de-privacidade', 'Site\Home::politicaDePrivacidade');
//--?--

//$routes->get('/busca', 'Site\Busca::index');

//$routes->get('/sobre', 'Site\Sobre::index');
$routes->get('/sobre', rowaRedir(BASE_URL_NEW.'/sobre'));

//$routes->get('/produtos', 'Site\Produtos::index');
$routes->get('/produtos', rowaRedir(BASE_URL_NEW.'/linhas'));

$routes->get('/produtos/video/(:any)', 'Site\Produtos::video/$1');
//Ok! - Apps

$routes->get('/produtos/(:any)', 'Site\Produtos::produto/$1');
//--?--

//$routes->get('/catalogo-online', 'Site\Home::catalogo_online');
$routes->get('/catalogo-online', rowaRedir(BASE_URL_NEW.'/linhas/catalogoonline'));

//$routes->get('/linhas', 'Site\Linhas::index');
$routes->get('/linhas', rowaRedir(BASE_URL_NEW.'/linhas'));

$routes->get('/linhas/(:any)', 'Site\Linhas::linha/$1');
//--?--

//$routes->get('/dimensionamento', 'Site\Dimensionamento::index');
$routes->get('/dimensionamento', rowaRedir(BASE_URL_NEW.'/dimensionamento'));

$routes->post('/dimensionamento/calculo', 'Site\Dimensionamento::calculo');
//--?--

$routes->post('/dimensionamento/solicita-contato', 'Site\Dimensionamento::contato');
//--?--

$routes->post('/dimensionamento/solicita-envio', 'Site\Dimensionamento::envioDimensionamento');
//--?--

//$routes->get('/treinamentos', 'Site\Treinamentos::index');
$routes->get('/treinamentos', rowaRedir(BASE_URL_NEW.'/treinamentos'));

$routes->post('/treinamentos/inscricao', 'Site\Treinamentos::inscricao');
//--?--

//Link treinamento: Café & Negócios | Rowa e ABRASIP
$routes->get('/treinamentos/cafe-e-negocios-rowa-e-abrasip', 'Site\Treinamentos::index/cafeenegocios');

//Link treinamento: Pressurização, Conforto & Negócios | Rowa e ABRASIP
$routes->get('/treinamentos/pressurizacao-conforto-e-negocios-rowa-e-abrasip', 'Site\Treinamentos::index/pressurizacaoeconforto2025');

//$routes->get('/novidades', 'Site\Novidades::index');
$routes->get('/novidades', rowaRedir(BASE_URL_NEW.'/novidades'));

$routes->get('/novidades/(:any)', 'Site\Novidades::exibeNovidade/$1');
//--?--

//OLD - $routes->get('/assistencias-e-vendedores', 'Site\Representantes::index');
//OLD - $routes->post('/assistencias-e-vendedores/consulta', 'Site\Representantes::consulta');

/*
$routes->get('/assistencias', 'Site\Representantes::index/assistencias');
$routes->post('/assistencias/buscar', 'Site\Representantes::buscar_assistencias');
$routes->post('/assistencias/contatos', 'Site\Representantes::contatos');
$routes->post('/assistencias/click', 'Site\Representantes::click');
*/
$routes->get('/assistencias', rowaRedir(BASE_URL_NEW.'/assistencias'));

//$routes->get('/vendedores', 'Site\Representantes::index/vendedores');
$routes->get('/vendedores', rowaRedir(BASE_URL_NEW.'/vendedores'));

//$routes->get('/rowabim', 'Site\GetBIM::index');
$routes->get('/rowabim', rowaRedir(BASE_URL_NEW.'/rowabim'));

//$routes->get('/perguntas-frequentes', 'Site\FAQ::index');
$routes->get('/perguntas-frequentes', rowaRedir(BASE_URL_NEW.'/faq'));

//$routes->get('/downloads', 'Site\Downloads::index');
$routes->get('/downloads', rowaRedir(BASE_URL_NEW.'/downloads'));

$routes->get('/downloads/(arquivos|produtos)/(:num)/(:any)', 'Site\Downloads::DownloadArquivo/$1/$2');
//Ok!

//API
$routes->options('/api/v1/(:any)', 'Site\API::options');
$routes->options('/api/v1/(:any)/(:any)', 'Site\API::options');
$routes->options('/api/v1/(:any)/(:any)/(:any)', 'Site\API::options');
$routes->get('/api/v1/health', 'Site\API::health');
$routes->get('/api/v1/home', 'Site\API::home');
$routes->get('/api/v1/linhas', 'Site\API::linhas');
$routes->get('/api/v1/linhas/(:any)/produtos', 'Site\API::linhas_produtos/$1');
$routes->get('/api/v1/produtos/(:any)', 'Site\API::produto/$1');
$routes->get('/api/v1/faq', 'Site\API::faq');
$routes->get('/api/v1/.*', 'Site\API::index');

//Admin
$routes->get('/admin', 'Admin\Admin::login');
$routes->post('/admin/auth', 'Admin\Admin::auth');
$routes->get('/admin/sair', 'Admin\Admin::logout');

$routes->get('/admin/dashboard', 'Admin\Dashboard::index'); //Layout

$routes->get('/admin/faq', 'Admin\FAQ::index'); //Lista
$routes->get('/admin/faq/nova', 'Admin\FAQ::formularioNova'); //Form
$routes->get('/admin/faq/editar/(:num)', 'Admin\FAQ::formularioEditar/$1'); //Form
$routes->post('/admin/faq/cadastrar', 'Admin\FAQ::cadastrar'); //Ajax
$routes->post('/admin/faq/atualizar', 'Admin\FAQ::atualizar'); //Ajax
$routes->delete('/admin/faq/deletar/(:num)', 'Admin\FAQ::deletar/$1'); //Ajax

$routes->get('/admin/linhas', 'Admin\Linhas::listar'); //Lista
$routes->get('/admin/linhas/nova', 'Admin\Linhas::formularioNova'); //Form
$routes->get('/admin/linhas/editar/(:num)', 'Admin\Linhas::formularioEditar/$1'); //Form
$routes->post('/admin/linhas/cadastrar', 'Admin\Linhas::cadastrar'); //Ajax
$routes->get('/admin/linhas/slug', 'Admin\Linhas::geraSlug/$1'); //Ajax
$routes->get('/admin/linhas/deletar/(:num)', 'Admin\Linhas::deletar/$1'); //Ajax
$routes->post('/admin/linhas/atualizar', 'Admin\Linhas::atualizar'); //Ajax

$routes->get('/admin/dimensionamentos', 'Admin\Dimensionamentos::listar'); //Lista
$routes->get('/admin/dimensionamentos/exportar', 'Admin\Dimensionamentos::exportar'); //Download
$routes->get('/admin/dimensionamentos/infos/(:num)', 'Admin\Dimensionamentos::infos/$1'); //Lista
$routes->delete('/admin/dimensionamentos/deletar/(:num)', 'Admin\Dimensionamentos::deletar/$1'); //Ajax

$routes->get('/admin/representantes', 'Admin\Representantes::listar'); //Lista
$routes->get('/admin/representantes/log', 'Admin\Representantes::log'); //Lista
$routes->get('/admin/representantes/novo', 'Admin\Representantes::formularioNovo'); //Form
$routes->get('/admin/representantes/editar/(:num)', 'Admin\Representantes::formularioEditar/$1'); //Form
$routes->post('/admin/representantes/cadastrar', 'Admin\Representantes::cadastrar'); //Ajax
$routes->get('/admin/representantes/deletar/(:num)', 'Admin\Representantes::deletar/$1'); //Ajax
$routes->post('/admin/representantes/atualizar', 'Admin\Representantes::atualizar'); //Ajax

$routes->get('/admin/banners', 'Admin\Banners::listar'); //Lista
$routes->get('/admin/banners/novo', 'Admin\Banners::formularioNovo'); //Form
$routes->get('/admin/banners/editar/(:num)', 'Admin\Banners::formularioEditar/$1'); //Form
$routes->post('/admin/banners/cadastrar', 'Admin\Banners::cadastrar'); //Ajax
$routes->get('/admin/banners/deletar/(:num)', 'Admin\Banners::deletar/$1'); //Ajax
$routes->post('/admin/banners/atualizar', 'Admin\Banners::atualizar'); //Ajax

$routes->get('/admin/textos', 'Admin\Textos::listar'); //Lista
$routes->get('/admin/textos/dados/(:num)', 'Admin\Textos::getDados/$1'); //Form
$routes->get('/admin/textos/editar/(:num)', 'Admin\Textos::formularioEditar/$1'); //Form
$routes->post('/admin/textos/atualizar', 'Admin\Textos::atualizar'); //Ajax

$routes->get('/admin/produtos', 'Admin\Produtos::listar'); //Lista
$routes->get('/admin/produtos/novo', 'Admin\Produtos::formularioNovo'); //Form
$routes->get('/admin/produtos/editar/(:num)', 'Admin\Produtos::formularioEditar/$1'); //Form
$routes->post('/admin/produtos/cadastrar', 'Admin\Produtos::cadastrar'); //Ajax
$routes->get('/admin/produtos/slug', 'Admin\Produtos::geraSlug/$1'); //Ajax
$routes->delete('/admin/produtos/deletar/(:num)', 'Admin\Produtos::deletar/$1'); //Ajax
$routes->post('/admin/produtos/atualizar', 'Admin\Produtos::atualizar'); //Ajax

$routes->get('/admin/treinamentos', 'Admin\Treinamentos::listar'); //Lista
$routes->get('/admin/treinamentos/novo', 'Admin\Treinamentos::formularioNovo'); //Form
$routes->get('/admin/treinamentos/editar/(:num)', 'Admin\Treinamentos::formularioEditar/$1'); //Form
$routes->post('/admin/treinamentos/cadastrar', 'Admin\Treinamentos::cadastrar'); //Ajax
$routes->delete('/admin/treinamentos/deletar/(:num)', 'Admin\Treinamentos::deletar/$1'); //Ajax
$routes->post('/admin/treinamentos/atualizar', 'Admin\Treinamentos::atualizar'); //Ajax

$routes->get('/admin/treinamentos/inscricoes/(:num)', 'Admin\TreinamentosInscricoes::listar/$1'); //Lista
$routes->delete('/admin/treinamentos/inscricoes/deletar/(:num)', 'Admin\TreinamentosInscricoes::deletar/$1'); //Ajax

$routes->get('/admin/arquivos', 'Admin\Arquivos::listar'); //Lista
$routes->get('/admin/arquivos/novo', 'Admin\Arquivos::formularioNovo'); //Form
$routes->get('/admin/arquivos/editar/(:num)', 'Admin\Arquivos::formularioEditar/$1'); //Form
$routes->post('/admin/arquivos/cadastrar', 'Admin\Arquivos::cadastrar'); //Ajax
$routes->delete('/admin/arquivos/deletar/(:num)', 'Admin\Arquivos::deletar/$1'); //Ajax
$routes->post('/admin/arquivos/atualizar', 'Admin\Arquivos::atualizar'); //Ajax

$routes->get('/admin/log', 'Admin\Log::listar'); //Lista
$routes->get('/admin/log/(:num)', 'Admin\Log::listar/$1'); //Lista

$routes->get('/admin/downloads', 'Admin\Downloads::listar'); //Lista

$routes->get('/admin/novidades', 'Admin\Novidades::listar'); //Lista
$routes->get('/admin/novidades/nova', 'Admin\Novidades::formularioNova'); //Form
$routes->get('/admin/novidades/editar/(:num)', 'Admin\Novidades::formularioEditar/$1'); //Form
$routes->post('/admin/novidades/cadastrar', 'Admin\Novidades::cadastrar'); //Ajax
$routes->get('/admin/novidades/slug', 'Admin\Novidades::geraSlug/$1'); //Ajax
$routes->delete('/admin/novidades/deletar/(:num)', 'Admin\Novidades::deletar/$1'); //Ajax
$routes->post('/admin/novidades/atualizar', 'Admin\Novidades::atualizar'); //Ajax

$routes->get('/admin/lojistas', 'Admin\Lojistas::listar'); //Lista
$routes->get('/admin/lojistas/novo', 'Admin\Lojistas::formularioNovo'); //Form
$routes->get('/admin/lojistas/editar/(:num)', 'Admin\Lojistas::formularioEditar/$1'); //Form
$routes->post('/admin/lojistas/cadastrar', 'Admin\Lojistas::cadastrar'); //Ajax
$routes->get('/admin/lojistas/deletar/(:num)', 'Admin\Lojistas::deletar/$1'); //Ajax
$routes->post('/admin/lojistas/atualizar', 'Admin\Lojistas::atualizar'); //Ajax

$routes->get('/plugin-lojistas-rowa/(:any)', 'Site\Lojistas::index/$1'); //Site

$routes->get('/admin/appmobile', 'Admin\AppMobile::index'); //Tela principal
$routes->get('/admin/appmobile/logs', 'Admin\AppMobile::logs'); //Tela principal
$routes->get('/admin/appmobile/update-json', 'Admin\AppMobile::gerarJsonApp'); //Ajax
$routes->post('/app/info', 'Admin\AppMobile::info'); //Ajax - URL pública para o log

/**
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
