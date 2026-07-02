<?php
    echo View('site/general/header',
        [
            'title' => 'Produtos',
            'meta_title' => textoSite(41),
            'css' => ['produtos']
        ]
    );
?>

<main>

    <div class="produtos container my-3">

        <?php
        echo View('site/general/breadcrumb', ['breadcrumb' => [
            'Produtos' => '',
        ]]);
        ?>

        <div class="row my-3 px-2 lista-produtos">

            <div class="col-12">
                <h1>Produtos</h1>

                <div class="row py-2">
                    <div class="col-12 text-center">
                        <a class="btn" href="<?= base_url('/catalogo-online') ?>">Clique aqui e veja nosso catálogo de produtos</a>
                    </div>
                </div>

                <?php $lng = null; ?>

                <?php foreach($linhas as $linha): ?>

                    <?php if($linha->qtd_produtos == 0) continue; ?>

                    <?php if($lng != $linha->linha_grupo): ?>

                    <?php if($lng != null): ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="row">

                        <div class="col-12 pt-3 mb-2">
                            <h2 id="<?= corrigeNomeLinhaMenu($linha->linha_grupo) ?>"><?= $linha->linha_grupo ?></h2>
                        </div>

                        <div class="row col-12 pt-3 mb-2">

                    <?php endif; ?>

                        <div class="col-sm-4 col-md-3 col-xl-2 mx-auto p-0 mb-2 text-center">
                            <a class="d-block linha" href="<?= base_url('/linhas/'.$linha->linha_slug) ?>">
                                <div>
                                    <img class="mb-2" src="<?= base_url('/arquivos/linhas/'.$linha->linha_icone) ?>" alt="<?= $linha->linha_nome ?>" title="<?= $linha->linha_nome ?>">
                                </div>
                                <div class="linha-nome">
                                    <?= $linha->linha_nome ?>
                                </div>
                                <div class="qtd-produtos">
                                    <?= $linha->qtd_produtos.' produto'.($linha->qtd_produtos > 1 ? 's' : '') ?>
                                </div>
                            </a>
                        </div>

                    <?php $lng = $linha->linha_grupo; ?>

                <?php endforeach; ?>

            </div>

            <div class="col-12 mb-3 mt-2 text-center">
                <hr class="mb-5">
                
                <img class="img-casa-3d" usemap="#img-casa-3d-map" src="<?= base_url('/static/images/casa-3D-bombas-rowa.jpg') ?>" alt="Casa 3D - Bombas Rowa">

                <map name="img-casa-3d-map">
                    <area alt="Linha SFL" title="Linha SFL" href="<?= base_url('/linhas/linha-sfl') ?>" coords="364,119,27,350" shape="rect">
                    <area alt="Linha Eletrobombas Sanitárias" title="Linha Eletrobombas Sanitárias" href="<?= base_url('/linhas/linha-eletrobombas-sanitarias') ?>" coords="372,120,712,366" shape="rect">
                    <area alt="Linha Inteligente" title="Linha Inteligente" href="<?= base_url('/linhas/linha-inteligente') ?>" coords="7,552,212,827" shape="rect">
                    <area alt="Linha Eletrobombas Sanitárias" title="Linha Eletrobombas Sanitárias" href="<?= base_url('/linhas/linha-eletrobombas-sanitarias') ?>" coords="220,553,430,828" shape="rect">
                    <area alt="Rowa Tandem" title="Rowa Tandem" href="<?= base_url('/linhas/rowa-tandem') ?>" coords="444,553,738,827" shape="rect">
                </map>

            </div>

        </div>
        
    </div>
    
</main>

<?php echo View('site/produtos-destaques', ['destaques' => $destaques]); ?>

<?php echo View('site/general/footer', ['js' => ['produtos']]); ?>