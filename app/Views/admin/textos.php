<?php echo View('admin/general/header', ['css' => ['textos','datatables','summernote-bs4']]); ?>

<div class="admin-titulo">Textos do site</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Textos do site</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Alterado em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($textos as $txt) : ?>
                <tr>
                    <td><?= $txt->txt_id ?></td>
                    <td class="txt_descricao"><?= $txt->txt_descricao ?></td>
                    <td><?= $txt->txt_tipo ?></td>
                    <td><?= $txt->txt_data_ultima_alteracao ?></td>
                    <td>
                        <img class="edit" txt_id="<?= $txt->txt_id ?>" txt_tipo="<?= $txt->txt_tipo ?>" src="<?= base_url('static/admin/images/icon-edit.png') ?>" data-toggle="tooltip" title="Editar">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<!-- Modal infos -->
<div class="modal fade" id="modal-edit-texto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editando texto #<span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="spinner">
                <div class="d-flex justify-content-center pt-4 pb-0">
                    <div class="spinner-border text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="alert alert-danger ml-3 mr-3 mt-3 mb-0" role="alert"></div>
            <div class="modal-body">
                <h5 class="descricao-texto font-weight-bold"></h5>
                <div class="edit-txt">
                    <input type="text" class="form-control">
                </div>
                <div class="edit-html">
                    <div id="summernote"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button id="btn-salvar" type="button" class="btn btn-success">Salvar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal infos -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/summernote-bs4.js') ?>"></script>
<script src="<?= base_url('static/admin/js/textos.js?v=1.1') ?>"></script>

<?php echo View('admin/general/footer'); ?>