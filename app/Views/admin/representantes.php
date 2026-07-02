<?php echo View('admin/general/header', ['css' => ['representantes', 'datatables']]); ?>

<div class="admin-titulo">Assistências e Vendedores</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Assistências e Vendedores</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url() ?>/admin/representantes/novo" class="btn btn-success">Nova assistência ou vendedor</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Nome</th>
                <th>Cidade</th>
                <th>Alterado em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>

            <?php foreach ($representantes as $rep) : ?>
                <tr>
                    <td><?= $rep->arr_id ?></td>
                    <td class="arr_tipo"><?= $rep->arr_tipo ?></td>
                    <td class="arr_nome"><?= $rep->arr_nome ?></td>
                    <td><?= $rep->cid_nome . '-' . $rep->cid_estado_uf ?></td>
                    <td><?= $rep->arr_data_ultima_alteracao ?></td>
                    <td>
                        <img class="edit" arr_id="<?= $rep->arr_id ?>" src="<?= base_url('static/admin/images/icon-edit.png') ?>" data-toggle="tooltip" title="Editar">
                        <img class="delete" arr_id="<?= $rep->arr_id ?>" src="<?= base_url('static/admin/images/icon-delete.png') ?>" data-toggle="tooltip" title="Deletar">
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
                <h5 class="modal-title">Deletar <span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="spinner">
                <div class="d-flex justify-content-center pt-4 pb-1">
                    <div class="spinner-border text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="alert alert-danger ml-3 mr-3 mt-3 mb-0" role="alert"></div>
            <div class="modal-body">Deseja realmente deletar "<span></span>" do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/representantes.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>