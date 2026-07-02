<?php echo View('admin/general/header', ['css' => ['faq-form', 'summernote-bs4']]); ?>

<div class="admin-titulo">FAQ - Frequently Asked Questions</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/faq'); ?>">FAQ</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao=='atualizar'?'Atualizar FAQ':'Nova FAQ' ?></li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="row justify-content-center">

        <div class="alert alert-danger"></div>

        <div class="card faq-card-form">

            <div class="card-body">

                <h5 class="card-title"><?= $acao=='atualizar'?'Atualizar FAQ':'Nova FAQ' ?></h5>

                <form id="form-faq">

                    <input type="hidden" name="acao" id="acao-frm-faq" value="<?= $acao ?>">
                    <input type="hidden" name="id" id="faq_id" value="<?= $acao=='atualizar' ? $faq->faq_id : null ?>">

                    <div class="form-group">
                        <label for="faq_titulo">Título</label>
                        <input type="text" class="form-control" id="faq_titulo" name="faq_titulo" autocomplete="off" value="<?php echo($faq->faq_titulo ?? ''); ?>" maxlength="300">
                    </div>

                    <div class="form-group">
                        <label for="faq_ordem">Ordem</label>
                        <input type="number" id="faq_ordem" name="faq_ordem" class="form-control" autocomplete="off" value="<?= $faq->faq_ordem ?? '' ?>" maxlength="11">
                    </div>

                    <div class="form-group">
                        <div class="form-group">
                            <label for="faq_texto">Texto</label>
                            <div id="summernote"><?= $acao == 'atualizar' ? $faq->faq_texto : '' ?></div>
                        </div>
                    </div>

                    <div class="form-group float-right btn-group">
                        <a href="javascript:;" id="btn-form-go" class="btn btn-success"><?= $acao == 'atualizar' ? 'Salvar' : 'Criar FAQ' ?></a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

<script src="<?= base_url('static/admin/js/summernote-bs4.js?v=1.1') ?>"></script>
<script src="<?= base_url('static/admin/js/summernote-image-attributes.js') ?>"></script>
<script src="<?= base_url('static/admin/js/faq-form.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>