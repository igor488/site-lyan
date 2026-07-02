<?php echo View('site/general/header', ['css' => ['catalogo-online']]); ?>

<main>

    <div class="catalogo container my-3">

        <?php
            echo View('site/general/breadcrumb', ['breadcrumb' => [
                'Produtos' => base_url('/produtos'),
                'Catálogo online' => null,
            ]]);
        ?>

        <div class="row mt-3 px-2">
            <div class="col-12">
                <h2>Catálogo Online</h2>
                
                <div class="row my-3 px-2">
                    <iframe src="<?= textoSite(35) ?>" width="100%" height="750" seamless="seamless" scrolling="no" frameBorder="0" allowFullScreen allow="autoplay"></iframe>
                </div>

            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer'); ?>