<?php echo View('admin/general/header', ['css' => ['appmobile-logs','datatables']]); ?>

<div class="admin-titulo">Aplicativos mobile - Logs</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page"><a href="<?= base_url('/admin/appmobile') ?>">Aplicativos mobile</a></li>
            <li class="breadcrumb-item active" aria-current="page">Logs</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="os-list-title">Sistemas operacionais</div>

    <div class="os-list">
        <?php foreach($OSList as $os): ?>
            <div><strong><?= $os->os ?>:</strong> <?= $os->total ?> (<?= round(100 * $os->total/$totalLogs, 1) ?> %)</div>
        <?php endforeach; ?>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Navegador</th>
                <th>OS</th>
                <th>IP</th>
                <th>Data</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log) : ?>
                <?php
                    $json = json_decode($log->logapp_json);
                ?>
                <tr>
                    <td><?= $log->logapp_id ?></td>
                    <td><?= $log->logapp_tipo ?></td>
                    <td><?= isset($json->name) ? filter_var($json->name, FILTER_SANITIZE_STRING) : '' ?></td>
                    <td><?= isset($json->email) ? strtolower(filter_var($json->email, FILTER_SANITIZE_EMAIL)) : '' ?></td>
                    <td><?= $log->logapp_navegador ?></td>
                    <td><?= $log->OS ?></td>
                    <td><?= $log->logapp_ip ?></td>
                    <td><?= date('d/m/Y - H:i:s', strtotime($log->logapp_data)) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<!-- Modal infos -->
<div class="modal fade" id="modal-preview-banner" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview banner #<span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body img-preview"></div>
            <div class="modal-footer">
                <button type="button" data-dismiss="modal" class="btn btn-dark">OK</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal infos -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/appmobile-logs.js?v=1.1') ?>"></script>

<?php echo View('admin/general/footer'); ?>