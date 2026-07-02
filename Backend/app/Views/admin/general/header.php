<!DOCTYPE html>
<html lang="pt-BR">
    
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="<?= base_url('static/css/bootstrap.min.css') ?>">
        <link rel="stylesheet" href="<?= base_url('static/admin/css/admin-style.css?v=1.1'.ENVIRONMENT_CACHE_HELPER) ?>">

        <?php if(isset($css)): ?>
            <?php foreach($css as $css_item): ?>
                <link rel="stylesheet" href="<?= base_url('static/admin/css/'.$css_item.'.css?v=1.3'.ENVIRONMENT_CACHE_HELPER) ?>">
            <?php endforeach; ?>
        <?php endif; ?>

        <script>var base_url = '<?= base_url() ?>'</script>
        <script src="<?= base_url('static/js/jquery-3.5.1.min.js') ?>"></script>
        <script type="text/javascript">var BASEURL="<?php echo( base_url() ); ?>";</script>

        <title><?php echo TITULO_SITE.' - Administração'; ?></title>
    </head>

    <body>

        <aside>
            <img class="logo" src="<?= base_url('static/images/logos/logo-bombas-rowa.svg') ?>" alt="Bombas Rowa">

            <hr>

            <?php
            
            $menu = [
                ['titulo' => 'Dashboard', 'link' => 'dashboard', 'icone' => 'icon-arrow.png'],
                null,
                ['titulo' => 'Linhas', 'link' => 'linhas', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Produtos', 'link' => 'produtos', 'icone' => 'icon-arrow.png'],
                null,
                ['titulo' => 'Treinamentos', 'link' => 'treinamentos', 'icone' => 'icon-arrow.png'],
                null,
                ['titulo' => 'Assistências e Vendedores', 'link' => 'representantes', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Assistências - Log', 'link' => 'representantes/log', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Dimensionamentos', 'link' => 'dimensionamentos', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'FAQ', 'link' => 'faq', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Novidades', 'link' => 'novidades', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Lojistas', 'link' => 'lojistas', 'icone' => 'icon-arrow.png'],
                null,
                ['titulo' => 'Arquivos', 'link' => 'arquivos', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Aplicativos mobile', 'link' => 'appmobile', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Banners', 'link' => 'banners', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Downloads', 'link' => 'downloads', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Textos do site', 'link' => 'textos', 'icone' => 'icon-arrow.png'],
                ['titulo' => 'Log', 'link' => 'log', 'icone' => 'icon-arrow.png']
            ];

            ?>

            <div class="menu">
                <?php foreach($menu as $item): ?>
                    
                    <?php if(is_null($item)):
                        echo '<hr>';
                        continue;
                    endif; ?>

                    <a href="<?php echo( base_url( '/admin/'.$item[ 'link' ] ) ); ?>"><img src="<?= base_url('static/admin/images/'.$item['icone']) ?>"><?= $item['titulo'] ?></a>

                <?php endforeach; ?>
            </div>

            <a href="<?php echo( base_url( '/admin/sair' ) ); ?>" id="btn-sair" class="btn btn-outline-danger">Sair</a>

        </aside>

        <main>