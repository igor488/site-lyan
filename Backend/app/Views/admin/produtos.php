<?php echo View('admin/general/header', ['css' => ['produtos','datatables']]); ?>

<div class="admin-titulo">Produtos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Produtos</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/produtos/novo'); ?>" class="btn btn-success">Novo produto</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Ordem</th>
                <th>Linha</th>
                <th>Destaque</th>
                <th>Ativo</th>
                <th>Descontinuado</th>
                <th>Downloads</th>
                <th>Criado em</th>
                <th>Alterado em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $pro) : ?>
                <tr>
                    <td><?= $pro->pro_id ?></td>
                    <td class="pro_nome"><?= $pro->pro_nome ?></td>
                    <td data-sort="<?= $pro->pro_ordem ?>"><?= $pro->pro_ordem ?></td>
                    <td><?= $pro->linha_nome ?></td>
                    <td><?= $pro->pro_destaque?'Sim':'Não' ?></td>
                    <td><?= $pro->pro_ativo?'Sim':'Não' ?></td>
                    <td><?= $pro->pro_descontinuado?'Sim':'Não' ?></td>
                    <td data-sort="<?= $pro->total_downloads ?>"><?= empty( $pro->total_downloads ) ? '---' : $pro->total_downloads ?></td>
                    <td><?= date( 'd/m/Y - H:i:s', strtotime( $pro->pro_data_criacao ) ) ?></td>
                    <td><?= empty( $pro->pro_data_ultima_alteracao ) ? '---' : date( 'd/m/Y - H:i:s', strtotime( $pro->pro_data_ultima_alteracao ) ) ?></td>
                    <td>
                        <a href="<?= base_url('/admin/produtos/editar/'.$pro->pro_id) ?>">
                            <img class="edit" src="<?= base_url('static/admin/images/icon-edit.png') ?>" data-toggle="tooltip" title="Editar">
                        </a>
                        <img class="delete" pro_id="<?= $pro->pro_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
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
                <h5 class="modal-title">Deletar o produto <strong><span></span></strong></h5>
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
            <div class="modal-body">Deseja realmente deletar <strong><span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/produtos.js?v=1.3') ?>"></script>

<?php echo View('admin/general/footer'); ?>