<?php echo View('admin/general/header', ['css' => ['banners-form']]); ?>

<div class="admin-titulo">Banners</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( '/admin/banners' ) ); ?>">Banners</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> banner</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="d-flex justify-content-center">
        <div class="alert alert-danger ml-3 mr-3 mt-0" role="alert"></div>
    </div>

    <div class="d-flex justify-content-center h-100">

        <div class="card">

            <form>
                <input type="hidden" id="acao-frm-banner" value="<?= $acao == 'atualizar' ? 'atualizar' : 'cadastrar' ?>">
                <input type="hidden" name="id" value="<?= $acao=='atualizar'?$id:null ?>">

                <div class="card-header">
                    <h5 class="card-title"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> banner</h5>
                </div>

                <div class="card-body">

                    <?php if ($acao == 'atualizar') : ?>
                        <div class="banner-preview">
                            <img src="<?= base_url( '/arquivos/banners/'.$banner->ban_caminho_imagem ) ?>">
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="ban_titulo">Título</label>
                        <input type="text" id="ban_titulo" name="ban_titulo" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $banner->ban_titulo : '' ?>" maxlength="200">
                    </div>

                    <?php if ($acao == 'cadastrar') : ?>
                        <div class="form-group">
                            <label for="ban_arquivo">Arquivo <span class="text-secondary small">(1290px x 450px)</span></label>
                            <input type="file" id="ban_arquivo" class="form-control" accept=".jpg">
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="ban_link">Link</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><?= base_url() ?>/</span>
                            </div>
                            <input type="text" id="ban_link" name="ban_link" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $banner->ban_link : '' ?>" maxlength="500">
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-6">
                            <label for="ban_ativo">Ordem</label>
                            <input type="number" id="ban_ordem" name="ban_ordem" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $banner->ban_ordem : '0' ?>" min="0" max="9999">
                        </div>
                        <div class="col-6">
                            <label for="ban_ativo">Ativo</label>
                            <select id="ban_ativo" name="ban_ativo" class="form-control">
                                <option <?= ( $acao=='atualizar' && $banner->ban_ativo==1 ) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ( $acao=='atualizar' && $banner->ban_ativo==0 ) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>
                    </div>

                </div>

            </form>

            <div class="card-footer">
                <div class="float-right">
                    <button type="button" id="btn-form-go" class="btn btn-success"><?= $acao=='atualizar' ? 'Salvar' : 'Criar' ?></button>
                </div>
            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('static/admin/js/banners-form.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>