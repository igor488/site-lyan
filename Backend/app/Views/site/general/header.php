<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <?php
        if(isset($title_prefix_supress) and $title_prefix_supress == true){
            $tag_title = $title;
        } else {
            $tag_title = textoSite(3).(isset($title) ? ' - '. $title : '');
        }

        $page_meta_title = (isset($meta_title) and strlen(trim($meta_title)) > 0) ? $meta_title : textoSite(39);
    ?>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="keywords" content="<?= textoSite(17) ?>">

    <meta name="description" content="<?= textoSite(18) ?>">

    <meta name="title" content="<?= $page_meta_title ?>">

    <meta name="robots" content="index, follow">

    <?php if(ENVIRONMENT!=='development'): ?>
        <!-- Google Tag Manager -->
        <script>
            (function(w,d,s,l,i){
                w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-5L4FGXJL');
        </script>
        <!-- End Google Tag Manager -->
    <?php endif; ?>

    <meta property="og:title" content="<?= $page_meta_title ?>" />
    <meta property="og:description" content="<?= textoSite(18) ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:site_name" content="<?= textoSite(3) ?>" />
    <meta property="og:url" content="<?= base_url(uri_string()) ?>" />

    <meta property="og:image" content="<?= base_url('/static/images/logos/rowa-400-300.jpg') ?>" />
    <meta property="og:image:secure_url" content="<?= base_url('/static/images/logos/rowa-400-300.jpg') ?>" />
    <meta property="og:image:type" content="image/jpeg" />
    <meta property="og:image:width" content="400" />
    <meta property="og:image:height" content="300" />
    <meta property="og:image:alt" content="<?= textoSite(3) ?>" />

    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('/static/images/logos/rowa-180-180.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('/static/images/logos/rowa-32-32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('/static/images/logos/rowa-16-16.png') ?>">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>" />

    <link rel="stylesheet" href="<?= base_url('/static/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('/static/css/style.css?v=1.9'.ENVIRONMENT_CACHE_HELPER) ?>">

    <?php if(isset($css)): ?>
        <?php foreach($css as $css_item): ?>
            <link rel="stylesheet" href="<?= base_url('/static/css/'.$css_item.'.css?v=1.13'.ENVIRONMENT_CACHE_HELPER) ?>">
        <?php endforeach; ?>
    <?php endif; ?>

    <title><?= $tag_title ?></title>

</head>

<body>

    <?php if(ENVIRONMENT!=='development'): ?>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5L4FGXJL" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>

    <header class="bg-dark">
        
        <div id="redes-sociais">
            <div class="container">

                <div class="busca d-inline-block">
                    <form class="busca" action="/busca" method="GET">
                        <div class="form-inline">
                            <input type="search" class="form-control form-control-sm" name="q" placeholder="Busca" autocomplete="off">
                            <button type="submit" class="btn form-control-sm">
                                <img src="<?= base_url('static/images/search-icon.svg') ?>">
                            </button>
                            <span>|</span>
                        </div>
                    </form>
                </div>

                <div class="d-inline-block">
                    <a href="https://api.whatsapp.com/send?phone=5511982633598&text=Contato%20do%20site%20Rowa" target="_blank" rel="noopener" title="WhatsApp"><img src="<?= base_url('/static/images/social-icons/whatsapp.png') ?>" alt="WhatsApp"></a>
                    <a href="https://www.linkedin.com/company/bombas-rowa-do-brasil" target="_blank" rel="noopener" title="LinkedIn"><img src="<?= base_url('/static/images/social-icons/linkedin.png') ?>" alt="LinkedIn"></a>
                    <a href="https://www.instagram.com/bombasrowabrasil" target="_blank" rel="noopener" title="Instagram"><img src="<?= base_url('/static/images/social-icons/instagram.png') ?>" alt="Instagram"></a>
                    <a href="https://www.facebook.com/bombasrowadobrasil/" target="_blank" rel="noopener" title="Facebook"><img src="<?= base_url('/static/images/social-icons/facebook.png') ?>" alt="Facebook"></a>
                    <a href="https://www.youtube.com/channel/UCsj1O8Ik83ECRrpstnWpikA" target="_blank" rel="noopener" title="YouTube"><img src="<?= base_url('/static/images/social-icons/youtube.png') ?>" alt="YouTube"></a>
                    <a href="https://g.page/r/CSq0YVI9PFCzEB0/review" target="_blank" rel="noopener" title="Nos avalie"><img src="<?= base_url('/static/images/social-icons/google-review.png') ?>" alt="Nos avalie"></a>
                </div>

            </div>
        </div>

        <nav class="navbar container navbar-expand-lg navbar-dark">
            <a class="navbar-brand logo-rowa" href="<?= base_url('/') ?>">
                <img src="<?= base_url('/static/images/logos/logo-bombas-rowa-branco.svg') ?>" class="d-inline-block align-top" alt="Bombas Rowa" title="Bombas Rowa">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarRowa">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div id="navbarRowa" class="collapse navbar-collapse">
                <ul class="navbar-nav ml-auto">

                    <?php
                        $menu = [
                            [
                                'secao' => 'Home',
                                'link' => '/'
                            ],
                            [
                                'secao' => 'Sobre',
                                'link' => 'sobre'
                            ],
                            [
                                'secao' => 'Produtos',
                                'link' => 'produtos'
                            ],
                            [
                                'secao' => 'Dimensionamento',
                                'link' => 'dimensionamento'
                            ],
                            [
                                'secao' => 'Treinamentos',
                                'link' => 'treinamentos'
                            ],
                            [
                                'secao' => 'Novidades',
                                'link' => 'novidades'
                            ],
                            [
                                'secao' => 'Assistências',
                                'link' => 'assistencias'
                            ],
                            [
                                'secao' => 'Vendedores',
                                'link' => 'vendedores'
                            ],
                            [
                                'secao' => 'RowaBIM',
                                'link' => 'rowabim'
                            ],
                            [
                                'secao' => 'FAQ',
                                'link' => 'perguntas-frequentes'
                            ],
                            [
                                'secao' => 'Downloads',
                                'link' => 'downloads'
                            ],
                        ];
                    ?>

                    <?php foreach($menu as $menu_item): ?>

                        <?php if($menu_item['link']=='produtos'): ?>
                            
                            <li class="nav-item dropdown <?= uri_string()==$menu_item['link']?'active':'' ?>">
                                <a class="nav-link dropdown-toggle" href="<?= base_url('/'.$menu_item['link']) ?>"><?= $menu_item['secao'] ?></a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= base_url('/catalogo-online') ?>">Catálogo online</a></li>

                                    <?php
                                        $linhas = listaLinhas();

                                        foreach($linhas as $linha):
                                    ?>

                                        <li><a class="dropdown-item" href="<?= base_url('/produtos?linha='.corrigeNomeLinhaMenu($linha->linha_grupo)) ?>"><?= $linha->linha_grupo ?></a></li>

                                    <?php endforeach; ?>

                                </ul>
                            </li>

                        <?php elseif($menu_item['link']=='treinamentos'): ?>
                            
                            <li class="nav-item dropdown <?= uri_string()==$menu_item['link']?'active':'' ?>">
                                <a class="nav-link dropdown-toggle" href="<?= base_url('/'.$menu_item['link']) ?>"><?= $menu_item['secao'] ?></a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= base_url('/treinamentos?tipo=online') ?>">Online</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/treinamentos?tipo=abertos-ao-publico') ?>">Abertos ao público</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('/treinamentos?tipo=para-assistencias-tecnicas') ?>">Para assistências técnicas</a></li>
                                </ul>
                            </li>

                        <?php else: ?>
                            
                            <li class="nav-item <?= uri_string()==$menu_item['link']?'active':'' ?>">
                                <a class="nav-link" href="<?= base_url('/'.$menu_item['link']) ?>"><?= $menu_item['secao'] ?></a>
                            </li>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </ul>
            </div>

        </nav>

    </header>