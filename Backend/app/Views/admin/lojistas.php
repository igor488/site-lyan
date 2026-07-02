<?php echo View('admin/general/header', ['css' => ['lojistas','datatables']]); ?>

<div class="admin-titulo">Lojistas</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Lojistas</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url( 'admin/lojistas/novo' ); ?>" class="btn btn-success">Novo lojista</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome fantasia</th>
                <th>Razão social</th>
                <th>CNPJ</th>
                <th>Cidade</th>
                <th>Cadastrado em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($lojistas as $lojista): ?>
                <tr class="data-row">
                    <td data-order="<?= $lojista->loj_id ?>"><?= $lojista->loj_id ?></td>
                    <td class="loj_nome_fantasia"><?= $lojista->loj_nome_fantasia ?></td>
                    <td><?= $lojista->loj_razao_social ?></td>
                    <td><?= $lojista->loj_cnpj ?></td>
                    <td><?= $lojista->cid_nome.' - '.$lojista->cid_estado_uf ?></td>
                    <td><?= $lojista->loj_data_cadastro ?></td>
                    <td>
                        <img class="edit-lojista" loj_id="<?= $lojista->loj_id ?>" src="<?= base_url('static/admin/images/icon-edit.png'); ?>">
                        <img class="delete-lojista" loj_id="<?= $lojista->loj_id ?>" src="<?= base_url('static/admin/images/icon-delete.png'); ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
    </table>
        
</div>

<!-- Modal delete -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Deletar lojista #<span>-</span></h5>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">Deseja realmente deletar o lojista '<span></span>' selecionado?</div>
      <div class="alert alert-danger ml-3 mr-3 mt-0 mb-2"></div>
      <div class="modal-footer btn-group">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/lojistas.js?v=1.0'.ENVIRONMENT_CACHE_HELPER) ?>"></script>

<?php echo View('admin/general/footer'); ?>