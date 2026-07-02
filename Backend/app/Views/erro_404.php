<?php echo View('site/general/header', ['css' => ['erro_404']]); ?>

<main>

    <div class="erro_404 container my-3">

        <div class="row my-3 px-2">
            <div class="col-12">

                <h1>Erro 404 - Página não encontrada</h1>

                <h6 class="text-break"><?= $current_url ?></h6>

                <div class="row">
                    <div class="col-12 my-5">
                        A página que você estava tentando acessar não existe ou foi permanentemente removida.
                    </div>
                </div>

            </div>
        </div>

    </div>

    <?php echo View('site/produtos-destaques'); ?>

</main>

<?php echo View('site/general/footer'); ?>