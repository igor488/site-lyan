<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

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

    <link rel="stylesheet" href="<?= base_url('/static/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('/static/plugins/css/catalogo.css?v=1.0'.ENVIRONMENT_CACHE_HELPER) ?>">
    
    <title>Bombas Rowa</title>

</head>
<body>

    <?php if(ENVIRONMENT!=='development'): ?>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5L4FGXJL" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>

    <header>

        <div class="logo">
            <img src="<?= base_url('/static/images/logos/logo-bombas-rowa-branco.svg') ?>" class="d-inline-block align-top" alt="Bombas Rowa" title="Bombas Rowa">
        </div>
        
        <div class="titulo">Catálogo Online</div>

    </header>
    
    <main>
        <iframe src="<?= textoSite(35) ?>" width="100%" seamless="seamless" scrolling="no" frameBorder="0" allowFullScreen allow="autoplay"></iframe>
    </main>

    <?php echo View('site/general/analytics'); ?>

</body>
</html>