<?php echo View('site/general/header', ['title' => 'FAQ (Frequently Asked Questions) - Perguntas frequentes', 'meta_title' => textoSite(48), 'css' => ['faq']]); ?>

<main>

    <div class="faq container my-3">

        <?php
            echo View('site/general/breadcrumb', ['breadcrumb' => [
                'Perguntas frequentes' => null,
            ]]);
        ?>

        <div class="row mt-3 px-2">
            <div class="col-12">
                <h1>FAQ (<em>Frequently Asked Questions</em>) - Perguntas frequentes</h1>
                
                <div class="row my-3 px-2">
                    <?php foreach($faq as $f): ?>
                        <div class="faq-unit col-12 mb-3">
                            <div class="faq-list-title">
                                <div class="faq-title"><?= $f->faq_titulo ?></div>
                                <div class="clique-aqui">Clique aqui para ver a resposta</div>
                            </div>
                            <div class="faq-list-text mt-4 pl-3"><?= $f->faq_texto ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>

        <div class="text-center mb-4">
            <a class="btn" href="https://servidorseguro.mysuite2.com.br/client/login.php?sl=rwa" target="_blank" rel="noopener">
                Não encontrou sua pergunta? Clique aqui para abrir uma solicitação
            </a>
        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => ['faq']]); ?>