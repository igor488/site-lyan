<?php

namespace App\Controllers\Site;

use App\Controllers\BaseController;
use SimpleXMLElement;

class Home extends BaseController
{
    
    public function index()
    {
        $produtosModel = new \App\Models\ProdutosModel();
        $produtos = $produtosModel->listarDados(null, true);

        foreach ($produtos as $produto) {
            $produto->pro_imagem = !empty($produto->img_caminho)
                ? base_url('/arquivos/produtos/imagens/' . $produto->img_caminho)
                : '';

            $descricao = trim(strip_tags($produto->pro_descricao ?? ''));
            if (strlen($descricao) > 120) {
                $descricao = substr($descricao, 0, 117) . '...';
            }
            $produto->pro_descricao_resumida = $descricao;

            unset($produto->img_caminho);
            unset($produto->pro_descricao);
        }

        return view('site/home', ['produtos' => $produtos]);
    }

    public function politicaDePrivacidade()
    {
        return view('site/politica-de-privacidade');
    }

    public function catalogo_online()
    {
        return view('site/catalogo-online');
    }

    public function robots()
    {
        $robots = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Sitemap: ' . base_url('/sitemap.xml')
        ];

        $this->response->setContentType('text/plain');

        return implode("\n", $robots);
    }

    public function sitemap()
    {
        $sitemap = [
            [
                'loc' => base_url('/'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/sobre'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/produtos'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/dimensionamento'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/treinamentos'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/novidades'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/assistencias-e-vendedores'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/get-bim'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ],
            [
                'loc' => base_url('/downloads'),
                'lastmod' => date('Y-m-d'),
                'changefreq' => 'weekly'
            ]
        ];

        //Linhas
        $linhasModel = new \App\Models\LinhasModel();
        $linhas = $linhasModel->listarLinhasSite();

        foreach($linhas as $linha){
            if($linha->qtd_produtos!=0){
                $sitemap[] = [
                        'loc' => base_url('/linhas/'.$linha->linha_slug),
                        'lastmod' => date('Y-m-d'),
                        'changefreq' => 'weekly'
                ];
            }
        }

        //Produtos
        $produtosModel = new \App\Models\ProdutosModel();
        $produtos = $produtosModel->listarDados();

        foreach($produtos as $produto){
            if($produto->pro_ativo==1){
                $sitemap[] = [
                        'loc' => base_url('/produtos/'.$produto->pro_slug),
                        'lastmod' => date('Y-m-d'),
                        'changefreq' => 'weekly'
                ];
            }
        }

        //Novidades
        $novidadesModel = new \App\Models\NovidadesModel();
        $novidades = $novidadesModel->listarNovidadesSite();

        foreach($novidades as $novidade){
            $sitemap[] = [
                    'loc' => base_url('/novidades/'.$novidade->nov_slug),
                    'lastmod' => date('Y-m-d'),
                    'changefreq' => 'weekly'
            ];
        }


        $this->response->setContentType('application/xml');

        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8" ?><urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9" />');

        foreach($sitemap as $sm){
            $this->_array_to_xml(['url' => $sm], $xml);
        }

        return $xml->asXML();
    }

    private function _array_to_xml($array, &$xml)
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                if (!is_numeric($key)) {
                    $subnode = $xml->addChild($key);
                    $this->_array_to_xml($value, $subnode);
                } else {
                    $this->_array_to_xml($value, $subnode);
                }
            } else {
                $xml->addChild($key, $value);
            }
        }
    }

}
