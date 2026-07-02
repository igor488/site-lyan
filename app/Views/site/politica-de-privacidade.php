<?php echo View('site/general/header', ['title' => 'Política de Privacidade', 'css' => ['politica-de-privacidade']]); ?>

<main>

    <div class="politica container my-3 pb-2">

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1><?= textoSite(27) ?></h1>

                <div class="row mt-4">

                    <div class="col-12">
                        <?= textoSite(28) ?>
                    </div>

                </div>

            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer'); ?>