<?php
    echo View('site/general/header',
        [
            'title' => 'Linha '.$linha->linha_nome,
            'title_prefix_supress' => true,
            'meta_title' => $linha->linha_meta_title,
            'css' => ['linhas']
        ]
    );
?>

<main>

    <div class="linhas container my-3">

        <?php
        echo View('site/general/breadcrumb', ['breadcrumb' => [
            'Produtos' => base_url('/produtos'),
        ]]);
        ?>

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1><?= $linha->linha_nome ?></h1>

                <div class="row pt-3 mt-4 mb-3">

                    <?php foreach ($produtos as $produto) : ?>

                        <div class="col-sm-6 col-md-4 col-lg-4 col-xl-3 mx-auto mb-3 text-center">

                            <a href="<?= base_url('/produtos/'.$produto->pro_slug) ?>" class="card">
                                <div class="card-header">
                                    <?= $produto->pro_nome ?>
                                </div>
                                <div class="card-body">
                                    <img class="card-img-top" src="<?= base_url('/arquivos/produtos/imagens/'.$produto->img_caminho) ?>" alt="<?= $produto->pro_nome ?>">
                                </div>
                            </a>
                            
                        </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </div>

    </div>

    <?php echo View('site/produtos-destaques', ['destaques' => $destaques]); ?>

</main>

<?php echo View('site/general/footer'); ?>