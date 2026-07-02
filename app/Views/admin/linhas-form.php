<?php echo View('admin/general/header', ['css' => ['linhas-form']]); ?>

<div class="admin-titulo">Linhas</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?= base_url( 'admin/linhas' ); ?>">Linhas</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao=='atualizar'?'Atualizar linha':'Nova linha' ?></li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="row justify-content-center">

        <div class="alert alert-danger"></div>

        <div class="card linhas-card-form">
            <div class="card-body">
                <h5 class="card-title"><?= $acao=='atualizar'?'Atualizar linha':'Nova linha' ?></h5>
                <form id="form-linhas">

                    <input type="hidden" name="acao" value="<?= $acao ?>">
                    <input type="hidden" name="id" value="<?= $acao=='atualizar'?$id:null ?>">

                    <div class="form-group">
                        <label for="nome-linha">Nome da linha</label>
                        <input type="text" class="form-control" id="nome-linha" name="nome_linha" autocomplete="off" value="<?php echo( $form->linha_nome ?? '' ); ?>">
                    </div>

                    <div class="form-group">
                        <label for="slug-linha">Slug</label>
                        <input type="text" class="form-control" id="slug-linha" readonly name="slug_linha" autocomplete="off" value="<?php echo( $form->linha_slug ?? '' ); ?>">
                    </div>

                    <div class="form-group">
                        <label for="meta-title-linha">Meta Title da Linha</label>
                        <input type="text" class="form-control" id="meta-title-linha" name="linha_meta_title" autocomplete="off" value="<?php echo( $form->linha_meta_title ?? '' ); ?>" maxlength="55">
                    </div>

                    <div class="row">
                        <div class="form-group col-6">
                            <label for="linha_grupo">Grupo</label>
                            <input type="text" id="linha_grupo" name="linha_grupo" class="form-control" autocomplete="off" value="<?= $form->linha_grupo ?? '' ?>" maxlength="200">
                        </div>
                        <div class="form-group col-6">
                            <label for="linha_ordem">Ordem dentro do grupo</label>
                            <input type="text" id="linha_ordem" name="linha_ordem" class="form-control" autocomplete="off" value="<?= $form->linha_ordem ?? '' ?>" maxlength="11">
                        </div>
                    </div>

                    <div class="form-row mt-2">

                        <div class="form-group col-sm-2">
                            <?php  if( empty( $form->linha_icone ) ){  ?>
                            <img id="image-preview" class="img-form" src="<?php echo( base_url( 'static/images/no-img.jpg' ) ); ?>">
                            <?php  }else{  ?>
                            <img id="image-preview" class="img-form" src="<?php echo( base_url( '/arquivos/linhas/'.$form->linha_icone ) ); ?>">
                            <?php  }  ?>
                        </div>
    
                        <div class="form-group col-sm-10">
                            <label for="icone-linha">Arquivo do ícone da linha <span class="text-secondary small">(75px x 75px)</span></label>
                            <input type="file" class="form-control" id="icone-linha" name="icone_linha" autocomplete="off" accept=".jpg,.png">
                        </div>
                    </div>

                    <div class="form-group float-right btn-group">
                        <a href="javascript:;" id="btn-form-go" class="btn btn-success"><?= $acao=='atualizar'?'Salvar':'Criar linha' ?></a>
                    </div>

                </form>
            </div>
        </div>

    </div>

</div>

<script src="<?= base_url('static/admin/js/linhas-form.js?v=1.2') ?>"></script>
<script src="<?= base_url('static/admin/js/replace-special-characters.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>