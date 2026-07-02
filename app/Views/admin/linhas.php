<?php echo View('admin/general/header', ['css' => ['linhas','datatables']]); ?>

<div class="admin-titulo">Linhas</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Linhas</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url( 'admin/linhas/nova' ); ?>" class="btn btn-success">Nova Linha</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Nome</th>
                <th>Grupo</th>
                <th>Produtos</th>
                <th>Ordem</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($linhas as $linha): ?>
                <tr class="data-row">
                    <td><?= $linha->linha_id ?></td>
                    <td><?= $linha->linha_nome ?></td>
                    <td><?= $linha->linha_grupo ?></td>
                    <td><?= $linha->qtd_produtos ?></td>
                    <td><?= $linha->linha_ordem ?></td>
                    <td>
                        <img class="edit-linha" id_linha="<?= $linha->linha_id ?>" src="<?= base_url( 'static/admin/images/icon-edit.png' ); ?>">
                        <img class="delete-linha" id_linha="<?= $linha->linha_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>">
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
        <h5 class="modal-title">Deletar linha</h5>
        <button type="button" class="close" data-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">Deseja realmente deletar a linha selecionada?</div>
      <div class="modal-footer btn-group" role="group">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger">Deletar</button>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/linhas.js?v=1.1') ?>"></script>

<?php echo View('admin/general/footer'); ?>