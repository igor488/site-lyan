<?php echo View('admin/general/header', ['css' => ['treinamentos-inscricoes','datatables']]); ?>

<div class="admin-titulo">Inscriçõs para o treinamento "<?= $tre_titulo ?>"</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( 'admin/treinamentos' ) ); ?>">Treinamentos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Inscrições</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>RG</th>
                <th>Telefone</th>
                <th>E-mail</th>
                <th>Empresa</th>
                <th>CNPJ</th>
                <th>Data inscrição</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inscricoes as $ins) : ?>
                <tr>
                    <td><?= $ins->ins_id ?></td>
                    <td class="ins_nome"><?= $ins->ins_nome ?></td>
                    <td><?= $ins->ins_rg ?></td>
                    <td><?= $ins->ins_telefone ?></td>
                    <td><?= $ins->ins_email ?></td>
                    <td><?= $ins->ins_empresa ?></td>
                    <td><?= $ins->ins_empresa_cnpj ?></td>
                    <td><?= date( 'd/m/Y H:i:s', strtotime( $ins->ins_data_criacao ) ); ?></td>
                    <td>
                        <img class="delete" ins_id="<?= $ins->ins_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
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
                <h5 class="modal-title">Deletar inscrição #<span></span></h5>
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
            <div class="modal-body">Deseja realmente deletar a inscrição de <strong><span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/treinamentos-inscricoes.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>