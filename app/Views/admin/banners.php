<?php echo View('admin/general/header', ['css' => ['banners','datatables']]); ?>

<div class="admin-titulo">Banners do site</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Banners do site</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/banners/novo'); ?>" class="btn btn-success">Novo banner</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Preview</th>
                <th>Ordem</th>
                <th>Título</th>
                <th>Dimensões</th>
                <th>Link</th>
                <th>Ativo</th>
                <th>Criado em</th>
                <th>Alterado em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($banners as $ban) : ?>
                <tr>
                    <td><?= $ban->ban_id ?></td>
                    <td>
                        <img class="preview" ban_id="<?= $ban->ban_id ?>" ban_caminho_imagem="<?= base_url( '/arquivos/banners/'.$ban->ban_caminho_imagem ) ?>" src="<?= base_url( 'static/admin/images/icon-preview.png' ) ?>" data-toggle="tooltip" title="Preview">
                    </td>
                    <td><?= $ban->ban_ativo==1 ? $ban->ban_ordem : '' ?></td>
                    <td><?= $ban->ban_titulo ?></td>
                    <td><?= $ban->ban_dimensoes ?></td>
                    <td>
                        <a href="<?= base_url( $ban->ban_link ) ?>" target="_blank">
                            <img src="<?= base_url( 'static/admin/images/icon-link.png' ) ?>" data-toggle="tooltip" title="Link: <?= base_url( $ban->ban_link ) ?>">
                        </a>
                    </td>
                    <td><?= $ban->ban_ativo==1 ? 'Sim' : 'Não' ?></td>
                    <td><?php echo( empty( $ban->ban_data_criacao ) ? '---' : date( 'd/m/Y - H:i:s', strtotime( $ban->ban_data_criacao ) ) ); ?></td>
                    <td><?php echo( empty( $ban->ban_data_ultima_alteracao ) ? '---' : date( 'd/m/Y - H:i:s', strtotime( $ban->ban_data_ultima_alteracao ) ) ); ?></td>
                    <td>
                        <a href="<?= base_url( '/admin/banners/editar/'.$ban->ban_id ) ?>">
                            <img class="edit" src="<?= base_url( 'static/admin/images/icon-edit.png' ) ?>" data-toggle="tooltip" title="Editar">
                        </a>
                        <img class="delete" ban_id="<?= $ban->ban_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
                    </td>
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

<!-- Modal delete -->
<div class="modal fade" id="modalDelete" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Deletar banner #<span></span></h5>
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
            <div class="modal-body">Deseja realmente deletar o <strong>Banner <span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/banners.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>