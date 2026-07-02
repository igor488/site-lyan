<?php echo View('admin/general/header', ['css' => ['dimensionamentos', 'datatables']]); ?>

<div class="admin-titulo">Dimensionamentos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Dimensionamentos</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-export">
        <a href="<?= base_url( 'admin/dimensionamentos/exportar' ); ?>" target="_blank" class="btn btn-danger">Exportar CSV</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th>Origem</th>
                <th>Data</th>
                <th>Infos</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dimensionamentos as $dim) : ?>
                <tr>
                    <td><?= $dim->cdim_id ?></td>
                    <td><?= $dim->cdim_nome ?></td>
                    <td><?= $dim->cdim_email ?></td>
                    <td><?= $dim->cdim_telefone ?></td>
                    <td><?= $dim->cdim_origem ?></td>
                    <td><?= date( 'd/m/Y', strtotime( $dim->cdim_data ) )  ?></td> <?php /* data-sort="<?= $dim->cdim_data_timestamp ?>" */?>
                    <td>
                        <img class="infos-dim" cdim_id="<?= $dim->cdim_id ?>" src="<?= base_url('static/admin/images/icon-info-g.png') ?>" data-toggle="tooltip" title="Informações do dimensionamento">
                    </td>
                    <td>
                        <img class="delete" cdim_id="<?= $dim->cdim_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Modal infos -->
    <div class="modal fade" id="modal-infos" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Informações do dimensionamento #<span></span></h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div id="spinner">
                    <div class="d-flex justify-content-center pt-4 pb-4">
                        <div class="spinner-border text-danger" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="alert alert-danger ml-3 mr-3 mt-3" role="alert"></div>
                <div class="modal-body">
                    <table class="dim-infos">
                        <tr>
                            <td>#</td>
                            <td class="cdim_id"></td>
                        </tr>
                        <tr>
                            <td>Nome</td>
                            <td class="cdim_nome"></td>
                        </tr>
                        <tr>
                            <td>E-mail</td>
                            <td class="cdim_email"></td>
                        </tr>
                        <tr>
                            <td>Telefone</td>
                            <td class="cdim_telefone"></td>
                        </tr>
                        <tr>
                            <td>Data</td>
                            <td class="cdim_data"></td>
                        </tr>
                        <tr>
                            <td>IP</td>
                            <td class="cdim_ip"></td>
                        </tr>
                        <tr>
                            <td>Infos</td>
                            <td class="cdim_infos"></td>
                        </tr>
                        <tr>
                            <td>Origem</td>
                            <td class="cdim_origem"></td>
                        </tr>
                        <tr>
                            <td>Navegador</td>
                            <td class="cdim_navegador"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Ok</button>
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
                    <h5 class="modal-title">Deletar registro #<span></span></h5>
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
                <div class="modal-body">Deseja realmente deletar o registro #<span></span> do banco de dados?</div>
                <div class="modal-footer btn-group" role="group">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Fim Modal delete -->

</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/dimensionamentos.js?v=1.2') ?>"></script>

<?php echo View('admin/general/footer'); ?>