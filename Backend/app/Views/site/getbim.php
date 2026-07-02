<?php echo View('site/general/header', ['title' => 'RowaBIM', 'meta_title' => textoSite(47), 'css' => ['getbim']]); ?>

<main>
    
    <div class="getbim container my-3">
    
        <?php
            echo View('site/general/breadcrumb', ['breadcrumb' => [
                'RowaBIM' => '',
            ]]);
        ?>
    
        <div class="row my-3 px-2">
            <div class="col-12">
                <h1>RowaBIM</h1>
            </div>
        </div>
        
        <div class="row banner">
            <div class="col-12 text-center">
                <img src="static/images/banners-site/rowabim.jpg">
            </div>
        </div>

        <div class="row my-3 px-5">
            <div class="col-12 text-justify">
                <?= textoSite(5) ?>
            </div>
        </div>

        <div class="row py-2">
            <div class="col-12 text-center">
                <a class="btn" href="<?= textoSite(9) ?>" target="_blank" rel="noopener">
                    <?= textoSite(8) ?>
                </a>
                <a class="btn" href="<?= textoSite(7) ?>" target="_blank" rel="noopener">
                    <?= textoSite(6) ?>
                </a>
            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => []]); ?>