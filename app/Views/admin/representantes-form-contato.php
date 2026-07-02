<div class="row">
    <div class="form-group col-11">
        <label><?= $edit?$tipo:'' ?></label>
        <input type="text" class="form-control" autocomplete="off" tipo="<?= $edit?$tipo:'' ?>" value="<?= $edit?$value:'' ?>" maxlength="100">
    </div>
    <div class="form-group col-1">
        <img class="delete-contato" src="<?= base_url('static/admin/images/icon-delete.png') ?>" data-toggle="tooltip" title="Deletar">
    </div>
</div>