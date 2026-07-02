<?php echo View('admin/general/header', ['css' => ['log', 'datatables']]); ?>

<div class="admin-titulo">Log</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Log</li>
        </ol>
    </nav>
</div>

<div class="admin-content pb-3">

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>IP</th>
                <th>Data</th>
                <th>Navegador</th>
                <th data-toggle="tooltip" title="Informações do registro">Info</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($log as $l) : ?>
                <tr>
                    <td><?= $l->log_id ?></td>
                    <td><?= $l->usu_nome ?></td>
                    <td><?= $l->log_descricao ?></td>
                    <td><?= $l->log_ip ?></td>
                    <td><?= date( 'd/m/Y - H:i:s', strtotime( $l->log_data ) ) ?></td>
                    <td>
                        <img src="<?= base_url('static/admin/images/icon-info-g.png') ?>" data-toggle="tooltip" title="<?= $l->log_navegador ?>">
                    </td>
                    <td>
                        <?php if( !empty( $l->log_payload ) ): ?>
                        <img class="info-log" log_id="<?= $l->log_id ?>" src="<?= base_url('static/admin/images/icon-info-g.png') ?>" data-toggle="tooltip" title="Informações do registro">
                        <div class="d-none json-payload"><?= $l->log_payload ?></div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php  /*
    <nav class="mt-4 mb-0">
        <ul class="pagination justify-content-center">
            <li class="page-item disabled">
                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Anterior</a>
            </li>
            <li class="page-item"><a class="page-link" href="<?= base_url('admin/log/1') ?>">1</a></li>
            <li class="page-item"><a class="page-link" href="<?= base_url('admin/log/2') ?>">2</a></li>
            <li class="page-item"><a class="page-link" href="<?= base_url('admin/log/3') ?>">3</a></li>
            <li class="page-item page-link">...</li>
            <li class="page-item">
                <a class="page-link" href="<?= base_url('admin/log/2') ?>">Próximo</a>
            </li>
        </ul>
    </nav>
    */  ?>
    
</div>

<!-- Modal infos -->
<div class="modal fade" id="modal-infos" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Informações do log #<span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal infos -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/log.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>