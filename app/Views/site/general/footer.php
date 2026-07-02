    <div class="div-cookies">
        <div class="row">
            <div class="col-12 col-md-10 col-xl-11"><?= preg_replace('/href="\/?/i', 'href="'.base_url().'/', textoSite(25)) ?></div>
            <div class="col-12 col-md-2 col-xl-1">
                <button id="btn-cookies" class="btn form-control-sm"><?= textoSite(26) ?></button>
            </div>
        </div>
    </div>

    <footer class="bg-dark pb-2">
        <div class="container pt-2">
            <div class="row">
                <div class="col-12 text-center mt-0 mb-2">
                    <?= textoSite(21) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 mt-3">
                    <?= textoSite(22) ?>
                </div>
                <div class="col-sm-6 text-xl-right mt-3">
                    <?= textoSite(23) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-12 text-center mt-3">
                    <a class="politica-footer" href="<?= base_url('politica-de-privacidade') ?>" target="_blank">Política de privacidade e proteção de dados</a>
                </div>
            </div>
        </div>
    </footer>

    <script>const BASE_URL='<?php echo(base_url()); ?>';</script>

    <script src="<?= base_url('static/js/jquery-3.5.1.min.js') ?>"></script>
    <script src="<?= base_url('static/js/bootstrap.min.js') ?>"></script>

    <script src="<?= base_url('static/js/home.js?v=1.0'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/js/busca.js?v=1.0'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/js/cookies.js?v=1.3'.ENVIRONMENT_CACHE_HELPER) ?>"></script>

    <?php if(isset($js)): ?>
        <?php foreach($js as $jsItem): ?>
            <script src="<?= base_url('static/js/'.$jsItem.'.js?v=1.8'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php
        //$request = \Config\Services::request();
        //if($request->getVar('mysuite') == 'true'){
            if(ENVIRONMENT!=='development'){
                echo View('site/general/mysuite');
            }
        //}
    ?>

    <?php echo View('site/general/analytics'); ?>

</body>

</html>