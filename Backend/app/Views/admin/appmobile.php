<?php echo View('admin/general/header', ['css' => ['appmobile']]); ?>

<div class="admin-titulo">Aplicativos mobile</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Aplicativos mobile</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <?php
        //var_dump(get_defined_constants(true));
    ?>

    <div class="d-flex justify-content-center h-100">
        <div class="card">

            <div class="card-header">
                <h5 class="card-title">Bancos de dados dos aplicativos</h5>
            </div>

            <div class="card-body">
                <?php
                    function destacaHash($hash){
                        return substr($hash,0,-4).'<b>'.substr($hash,-4).'</b>';
                    }
                ?>
                <div>
                    <div id="hash-contatos"><b>Hash do BD de contatos:</b> <span><?= $hashes ? destacaHash($hashes->hashes->contatos) : '' ?></span></div>
                    <div id="hash-produtos"><b>Hash do BD de produtos:</b> <span><?= $hashes ? destacaHash($hashes->hashes->produtos) : '' ?></span></div>
                    <div id="hash-imagens"><b>Hash do BD de imagens:</b> <span><?= $hashes ? destacaHash($hashes->hashes->imagens) : '' ?></span></div>
                    <div id="hash-data"><b>Data da última atualização:</b> <span><?= $hashes ? (new Datetime($hashes->last_update))->setTimezone(new DateTimeZone(date_default_timezone_get()))->format('d/m/Y H:i:s') : '' ?></span></div>
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-center">
                    <div class="alert alert-danger ml-3 mr-3 mt-0"></div>
                </div>

                <div class="d-flex justify-content-center">
                    <div class="alert alert-success ml-3 mr-3 mt-0"></div>
                </div>
    
                <div class="btn-atualizar">
                    <button id="btn-atualizar-dados" class="btn btn-danger">Atualizar bancos de dados dos aplicativos</button>
                </div>
            </div>
        
        </div>

    </div>

    <div class="d-flex justify-content-center h-100 mt-4">
        <div class="card">

            <div class="card-header">
                <h5 class="card-title">Logs dos aplicativos</h5>
            </div>

            <div class="card-body text-center">
                <?php foreach($totalAtividades as $ativ): ?>
                    Total de <b><?= number_format($ativ->total, 0, ',', '.') ?></b> atividades do tipo <b><?= strtolower($ativ->logapp_tipo) ?></b><br>
                <?php endforeach; ?>
            </div>

            <div class="card-footer">
                <div class="btn-atualizar">
                    <a href="<?= base_url('/admin/appmobile/logs') ?>" class="btn btn-danger">Ver log completo</a>
                </div>
            </div>
        
        </div>

    </div>

</div>

<script src="<?= base_url('static/admin/js/appmobile.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>