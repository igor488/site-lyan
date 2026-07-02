<?php echo View('site/general/header', ['title' => 'Novidades', 'meta_title' => textoSite(44), 'css' => ['novidades']]); ?>

<main>

    <div class="novidades container my-3 pb-2">

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1>Novidades</h1>

                <div class="row mt-4">

                    <?php foreach($novidades as $novidade): ?>

                        <div class="col-md-6 col-lg-4 col-xl-3 mb-3">
                        
                            <a href="<?= base_url('/novidades/'.$novidade->nov_slug) ?>" class="card">
                                <img class="card-img-top" src="<?= base_url('/arquivos/novidades/'.$novidade->nov_imagem_destaque_caminho) ?>" alt="<?= $novidade->nov_titulo ?>">
                                <div class="card-body font-weight-bold">
                                    <?= $novidade->nov_titulo ?>
                                </div>
                            </a>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer'); ?>