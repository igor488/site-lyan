<?php echo View('admin/general/header', ['css' => ['novidades','datatables']]); ?>

<div class="admin-titulo">Novidades</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Novidades</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/novidades/nova'); ?>" class="btn btn-success">Nova novidade</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Ativa</th>
                <th>Data</th>
                <th>Data última alteração</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($novidades as $nov) : ?>
                <tr>
                    <td><?= $nov->nov_id ?></td>
                    <td class="nov_titulo"><?= $nov->nov_titulo ?></td>
                    <td><?= $nov->nov_ativa?'Sim':'Não' ?></td>
                    <td><?= date( 'd/m/Y - H:i:s', strtotime( $nov->nov_data_inserido ) ) ?></td>
                    <td><?= date( 'd/m/Y - H:i:s', strtotime( $nov->nov_data_ultima_alteracao ) ) ?></td>
                    <td>
                        <a href="<?= base_url( '/admin/novidades/editar/'.$nov->nov_id ) ?>">
                            <img class="edit" src="<?= base_url('static/admin/images/icon-edit.png') ?>" data-toggle="tooltip" title="Editar">
                        </a>
                        <img class="delete" data-nov_id="<?= $nov->nov_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<!-- Modal delete -->
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deletar novidade #<span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="spinner">
                <div class="d-flex justify-content-center pt-4 pb-1">
                    <div class="spinner-border text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="alert alert-danger ml-3 mr-3 mt-3 mb-0" role="alert"></div>
            <div class="modal-body">Deseja realmente deletar a novidade <strong><span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/novidades.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>