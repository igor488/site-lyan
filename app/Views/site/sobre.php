<?php echo View('site/general/header', ['title' => 'Sobre', 'meta_title' => textoSite(40), 'css' => ['sobre','colorbox']]); ?>

<main>

    <div class="sobre container my-3">

        <?php
            echo View('site/general/breadcrumb', ['breadcrumb' => [
                'Sobre' => '',
            ]]);
        ?>

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1>Sobre</h1>
            </div>
        </div>

        <div class="row banner">
            <div class="col-12">
                <img src="<?= base_url('static/images/banners-site/sobre.jpg') ?>">
            </div>
        </div>

        <div class="row my-3 px-5">
            <div class="col-12 text-justify">
                <h2>Missão</h2>
                <?= textoSite(12) ?>
            </div>
        </div>

        <div class="row my-3 px-5">
            <div class="col-12 text-justify">
                <h2>Visão</h2>
                <?= textoSite(11) ?>
            </div>
        </div>

        <div class="row my-3 px-5">
            <div class="col-12 text-justify">
                <h2>Nossa História</h2>
                <?= textoSite(13) ?>
            </div>
        </div>

        <div class="row my-3 px-5 mb-4">

            <div class="col-lg-6 video">
                <h2>Vídeo</h2>
                <iframe src="https://www.youtube.com/embed/bdWbCXSB6Lg" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>

            <div class="col-lg-6 fotos">
                <h2>Fotos</h2>
                <div>
                    <?php foreach(range(1,8) as $num): ?>
                    <a class="group-sobre" href="<?= base_url('static/images/sobre/sobre-rowa-'.$num.'.jpg') ?>">
                        <img src="<?= base_url('static/images/sobre/thumbs/sobre-rowa-'.$num.'.jpg') ?>">
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => ['jquery.colorbox','sobre']]); ?>