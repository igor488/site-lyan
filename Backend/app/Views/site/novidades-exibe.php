<?php echo View('site/general/header', ['title' => 'Novidades - '.$novidade->nov_titulo, 'css' => ['novidades']]); ?>

<main>

    <div class="novidades container my-3">

        <?php
        echo View('site/general/breadcrumb', ['breadcrumb' => [
            'Novidades' => base_url('/novidades'),
            $novidade->nov_titulo => ''
        ]]);
        ?>

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1><?= $novidade->nov_titulo ?></h1>

                <div class="row">

                    <article class="col-12">
                        <?= $novidade->nov_texto ?>
                    </article>

                    <div class="col-12 mt-4 mb-3 text-right font-italic data-publicacao">
                        Publicada em <?= $novidade->nov_data_inserido ?>
                    </div>

                </div>

            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer'); ?>