<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use DateTime;

class API extends BaseController
{
    /**
     * Token compartilhado entre o frontend e a API.
     * Pode ser sobrescrito via variável de ambiente para não deixar o segredo fixo no código.
     */
    private string $apiToken;

    /**
     * Indica se a requisição atual passou pela autenticação.
     */
    private bool $auth = false;

    /**
     * Origens permitidas para chamadas do frontend local.
     */
    private array $allowedOrigins = [
        'http://localhost:5173',
        'http://localhost:5174',
        'http://127.0.0.1:5173',
        'http://127.0.0.1:5174',
        'http://localhost:3000',
        'http://127.0.0.1:3000',
    ];

    /**
     * Métodos HTTP aceitos pela API pública.
     */
    private array $allowedMethods = ['GET', 'OPTIONS'];

    /**
     * Inicializa os headers de CORS e valida a autenticação da requisição.
     */
    public function __construct()
    {
        $this->apiToken = env('API_PUBLIC_TOKEN', 'vFqhA6DpX5eY2uy5uHzTZHjG6WtVw77MK2vmiaVDqYATE2sJ73sx1UrkBlokfMjg');
        $this->_setSecurityHeaders();
        $this->_setCorsHeaders();
        $this->authenticateRequest();
    }

    /**
     * Rota padrão para endpoints não encontrados.
     */
    public function index()
    {
        return $this->response->setStatusCode(404)->setJSON([
            'status' => false,
            'message' => 'Página não encontrada',
        ]);
    }

    /**
     * Resposta para preflight do navegador.
     */
    public function options($path = null)
    {
        $this->_setCorsHeaders();

        return $this->response->setStatusCode(200)->setJSON([
            'status' => true,
            'message' => 'OK',
        ]);
    }

    /**
     * Endpoint simples de saúde da API.
     */
    public function health()
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        return $this->response->setJSON([
            'status' => true,
            'datetime' => (new DateTime())->format('Y-m-d\TH:i:s\Z'),
        ]);
    }

    /**
     * Lista os produtos expostos para o frontend.
     */
    public function home()
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        if (!$this->auth) {
            return $this->_erroAuth();
        }

        $produtosModel = new \App\Models\ProdutosModel();
        $produtos = $produtosModel->listarDados(null, true);

        foreach ($produtos as $produto) {
            $this->prepareProductForList($produto);
        }

        $data = [
            'total_produtos' => count($produtos),
            'produtos' => $produtos,
        ];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Lista as linhas disponíveis para o site/frontend.
     */
    public function linhas()
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        if (!$this->auth) {
            return $this->_erroAuth();
        }

        $linhasModel = new \App\Models\LinhasModel();
        $linhasDB = $linhasModel->listarLinhasSite();

        $linhasReturn = [];

        foreach ($linhasDB as $linha) {
            if ($linha->qtd_produtos == 0) {
                continue;
            }

            $linha->linha_icone = base_url('/arquivos/linhas/' . $linha->linha_icone);
            $linha->linha_qtd_produtos = (int) $linha->qtd_produtos;
            $linha->api_lista_produtos = base_url('/api/v1/linhas/' . $linha->linha_slug . '/produtos');

            unset($linha->linha_id);
            unset($linha->linha_slug);
            unset($linha->qtd_produtos);

            $linhasReturn[] = $linha;
        }

        $data = [
            'total_linhas' => count($linhasReturn),
            'linhas' => $linhasReturn,
        ];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Lista produtos relacionados a uma linha específica.
     */
    public function linhas_produtos($linha_slug = '')
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        if (!$this->auth) {
            return $this->_erroAuth();
        }

        $linha_slug = strtolower(trim($linha_slug));

        if (empty($linha_slug) || strlen($linha_slug) <= 3) {
            return $this->_erro('Slug incorreto');
        }

        $linhasModel = new \App\Models\LinhasModel();
        $linhaArray = $linhasModel->getBySlug($linha_slug);

        if (!$linhaArray || !is_array($linhaArray) || count($linhaArray) == 0) {
            return $this->_erro('Linha não encontrada');
        }

        $linha = $linhasModel->getById($linhaArray[0]->linha_id);

        $produtosModel = new \App\Models\ProdutosModel();
        $produtos = $produtosModel->listarDados($linha->linha_id, true);
        $totalProdutos = count($produtos);

        if ($totalProdutos == 0) {
            return $this->_erro('A linha não possui produtos', 204);
        }

        $linha = (object) [
            'linha_nome' => $linha->linha_nome,
            'linha_icone' => base_url('/arquivos/linhas/' . $linha->linha_icone),
            'linha_grupo' => $linha->linha_grupo,
            'linha_meta_title' => $linha->linha_meta_title,
        ];

        foreach ($produtos as $produto) {
            $this->prepareProductForList($produto);
        }

        $data = [
            'linha' => $linha,
            'total_produtos' => $totalProdutos,
            'produtos' => $produtos,
        ];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Retorna detalhes completos de um produto pelo slug.
     */
    public function produto($produto_slug = '')
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        if (!$this->auth) {
            return $this->_erroAuth();
        }

        helper('number');

        $produto_slug = strtolower(trim($produto_slug));

        if (empty($produto_slug) || strlen($produto_slug) <= 3) {
            return $this->_erro('Slug incorreto');
        }

        $produtosModel = new \App\Models\ProdutosModel();
        $produto = $produtosModel->getBySlug($produto_slug);

        if (!$produto || !is_array($produto) || count($produto) == 0) {
            return $this->_erro('Produto não encontrado');
        }

        $produto = array_shift($produto);
        $produto->pro_descontinuado = ($produto->pro_descontinuado == '1');
        $produto->pro_imagem = base_url('/arquivos/produtos/imagens/' . $produto->img_caminho);
        $produto->pro_link_whatsapp = 'https://api.whatsapp.com/send?phone=5511984440312&text=' . urlencode('Contato via aplicativo - Quero falar sobre o produto ' . $produto->pro_nome);

        $linhasModel = new \App\Models\LinhasModel();
        $linha = $linhasModel->getById($produto->linha_id);

        $linha->linha_icone = base_url('/arquivos/linhas/' . $linha->linha_icone);
        $linha->api_lista_produtos_linha = base_url('/api/v1/linhas/' . $linha->linha_slug . '/produtos');

        $arquivosDown = $produtosModel->listarDownloadsDoProduto($produto->pro_id);
        $downloads = [];

        foreach ($arquivosDown as $down) {
            $ext = '';

            if (!empty($down->arq_caminho) && strpos($down->arq_caminho, '.') !== false) {
                $f = pathinfo($down->arq_caminho);
                $ext = strtolower($f['extension']);
            }

            $downloads[] = [
                'nome' => $down->arq_tipo_arquivo . ' - ' . $produto->pro_nome . '.' . $ext,
                'ext' => $ext,
                'url' => base_url('/downloads/produtos/' . $down->arq_id . '/' . corrigeNomeArquivo($down->arq_tipo_arquivo . ' - ' . $produto->pro_nome . '.' . $ext)),
                'tamanho' => [
                    'bytes' => (float) $down->arq_tamanho_bytes,
                    'txt' => number_to_size($down->arq_tamanho_bytes),
                ],
            ];
        }

        $produto->downloads = $downloads;

        $relacionados = $produtosModel->listarProdutosRelacionados($produto->pro_id);
        $produto->pro_produtos_relacionados = $relacionados;

        foreach ($relacionados as $rel) {
            $rel->pro_imagem = base_url('/arquivos/produtos/imagens/' . $rel->img_caminho);
            $rel->api_ver_produto = base_url('/api/v1/produtos/' . $rel->pro_slug);
            unset($rel->pro_id);
            unset($rel->pro_slug);
            unset($rel->img_caminho);
        }

        unset($produto->pro_id);
        unset($produto->pro_exibe_dimensionamento);
        unset($produto->linha_nome);
        unset($produto->linha_slug);
        unset($produto->linha_id);
        unset($produto->img_caminho);

        unset($linha->linha_id);
        unset($linha->linha_slug);
        unset($linha->linha_ordem);

        $data = [
            'linha' => $linha,
            'produto' => $produto,
        ];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Retorna a lista de FAQ exposta para o frontend.
     */
    public function faq()
    {
        if (!$this->ensureMethodAllowed()) {
            return;
        }

        if (!$this->auth) {
            return $this->_erroAuth();
        }

        $FAQModel = new \App\Models\FAQModel();
        $listaFAQ = $FAQModel->listar();
        $total = ($listaFAQ ? count($listaFAQ) : 0);

        $listaFAQ_API = array_map(function ($f) {
            return [
                'faq_titulo' => $f->faq_titulo,
                'faq_texto' => $f->faq_texto,
            ];
        }, $listaFAQ);

        $data = [
            'total_faq' => $total,
            'faq' => $listaFAQ_API,
        ];

        return $this->response->setJSON([
            'status' => true,
            'data' => $data,
        ]);
    }

    /**
     * Valida o token enviado no header Authorization.
     */
    private function authenticateRequest(): void
    {
        $method = strtoupper($this->request->getMethod());

        if ($method === 'OPTIONS') {
            return;
        }

        if (!in_array($method, $this->allowedMethods, true)) {
            return;
        }

        $authHeader = trim($this->request->getHeaderLine('Authorization'));
        if ($authHeader === '') {
            return;
        }

        if (stripos($authHeader, 'Bearer ') === 0) {
            $authHeader = trim(substr($authHeader, 7));
        }

        $this->auth = ($authHeader === $this->apiToken);
    }

    /**
     * Garante que o método HTTP da requisição é aceito.
     */
    private function ensureMethodAllowed(): bool
    {
        $method = strtoupper($this->request->getMethod());

        if ($method === 'OPTIONS') {
            return true;
        }

        if (!in_array($method, $this->allowedMethods, true)) {
            $this->_erro('Método não permitido', 405);
            return false;
        }

        return true;
    }

    /**
     * Prepara um produto para o retorno em formato de lista.
     */
    private function prepareProductForList($produto): void
    {
        $produto->pro_imagem = !empty($produto->img_caminho)
            ? base_url('/arquivos/produtos/imagens/' . $produto->img_caminho)
            : '';

        $descricao = trim(strip_tags((string) ($produto->pro_descricao ?? '')));
        if (strlen($descricao) > 160) {
            $descricao = substr($descricao, 0, 157) . '...';
        }

        $produto->pro_descricao_resumida = $descricao;
        $produto->pro_destaque = ($produto->pro_destaque == '1');
        $produto->pro_descontinuado = ($produto->pro_descontinuado == '1');
        $produto->api_ver_produto = base_url('/api/v1/produtos/' . $produto->pro_slug);

        unset($produto->img_caminho);
        unset($produto->pro_descricao);
        unset($produto->pro_pressoes_dimensionamento);
        unset($produto->pro_ativo);
        unset($produto->pro_exibe_dimensionamento);
        unset($produto->pro_data_criacao);
        unset($produto->pro_data_ultima_alteracao);
        unset($produto->pro_ordem);
    }

    /**
     * Define os headers de segurança básicos da API.
     */
    private function _setSecurityHeaders(): void
    {
        $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('X-Content-Type-Options', 'nosniff');
        $this->response->setHeader('Referrer-Policy', 'no-referrer');
        $this->response->setHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
    }

    /**
     * Define os headers de CORS para permitir chamadas do frontend local.
     */
    private function _setCorsHeaders(): void
    {
        $request = \Config\Services::request();
        $origin = trim($request->getHeaderLine('Origin'));

        if ($origin !== '' && $this->isOriginAllowed($origin)) {
            $this->response->setHeader('Access-Control-Allow-Origin', $origin);
            $this->response->setHeader('Vary', 'Origin');
        }

        $this->response->setHeader('Access-Control-Allow-Methods', 'GET, OPTIONS');
        $this->response->setHeader('Access-Control-Allow-Headers', 'Authorization, Content-Type, X-Requested-With, Origin');
        $this->response->setHeader('Access-Control-Max-Age', '600');
    }

    /**
     * Verifica se a origem da requisição está autorizada.
     */
    private function isOriginAllowed(string $origin): bool
    {
        return in_array($origin, $this->allowedOrigins, true)
            || preg_match('/^https?:\/\/(localhost|127\.0\.0\.1)(:\d+)?$/', $origin) === 1;
    }

    /**
     * Resposta padrão para acesso não autorizado.
     */
    private function _erroAuth()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'status' => false,
            'message' => 'Acesso não autorizado',
        ]);
    }

    /**
     * Resposta padrão para erros de validação e fluxo da API.
     */
    private function _erro($message = 'Erro', $statusCode = 400)
    {
        return $this->response->setStatusCode($statusCode)->setJSON([
            'status' => false,
            'message' => $message,
        ]);
    }
}