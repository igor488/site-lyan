<?php echo View('admin/general/header', ['css' => ['faq','datatables']]); ?>

<div class="admin-titulo">FAQ - Frequently Asked Questions</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">FAQ - Frequently Asked Questions</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/faq/nova'); ?>" class="btn btn-success">Nova FAQ</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Ordem</th>
                <th>Alterada em</th>
                <th>Criada em</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($faq as $f): ?>
                <tr class="data-row">
                    <td><?= $f->faq_id ?></td>
                    <td><?= $f->faq_titulo ?></td>
                    <td><?= $f->faq_ordem ?></td>
                    <td><?= empty($f->faq_data_alteracao) ? '---' : date('d/m/Y - H:i:s', strtotime($f->faq_data_alteracao)) ?></td>
                    <td><?= empty($f->faq_data_cadastro) ? '---' : date('d/m/Y - H:i:s', strtotime($f->faq_data_cadastro)) ?></td>
                    <td>
                        <img class="edit-faq" id_faq="<?= $f->faq_id ?>" src="<?= base_url( 'static/admin/images/icon-edit.png' ); ?>">
                        <img class="delete-faq" id_faq="<?= $f->faq_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>">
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
        <h5 class="modal-title">Deletar FAQ</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">Deseja realmente deletar a FAQ selecionada?</div>
      <div class="modal-footer btn-group" role="group">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/faq.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>