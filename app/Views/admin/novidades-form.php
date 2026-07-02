<?php echo View('admin/general/header', ['css' => ['novidades-form', 'summernote-bs4']]); ?>

<div class="admin-titulo">Novidades</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( '/admin/novidades' ) ); ?>">Novidades</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao == 'atualizar' ? 'Atualizar' : 'Nova' ?> novidade</li>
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
                <input type="hidden" id="acao-frm-novidade" value="<?= $acao == 'atualizar' ? 'atualizar' : 'cadastrar' ?>">
                <?php  if( $acao=='atualizar' ){  ?>
                <input type="hidden" name="novidade_id" id="novidade_id" value="<?= $id ?>">
                <?php  }  ?>

                <div class="card-header">
                    <h5 class="card-title"><?= $acao == 'atualizar' ? 'Atualizar' : 'Nova' ?> novidade</h5>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="nov_titulo">Título</label>
                        <input type="text" id="nov_titulo" name="nov_titulo" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $novidade->nov_titulo : '' ?>" maxlength="200">
                    </div>

                    <div class="form-group">
                        <label for="nov_slug">Slug</label>
                        <input type="text" id="nov_slug" name="nov_slug" class="form-control" autocomplete="off" readonly value="<?= $acao == 'atualizar' ? $novidade->nov_slug : '' ?>" maxlength="200">
                    </div>

                    <div class="row">
                        <div class="form-group col-1">
                            <?php  if( !empty( $novidade->nov_imagem_destaque_caminho )  ){  ?>
                            <img id="image-preview" class="img-form" src="<?php echo( base_url( 'arquivos/novidades/'.$novidade->nov_imagem_destaque_caminho ) ); ?>">
                            <?php  }else{  ?>
                            <img id="image-preview" class="img-form" src="<?php echo( base_url( 'static/images/no-img.jpg' ) ); ?>">
                            <?php  }  ?>
                        </div>

                        <div class="form-group col-8">
                            <label for="nov_imagem_destaque_caminho">Imagem destaque <span class="text-secondary small">(250px x 250px)</span></label>
                            <input type="file" id="nov_imagem_destaque_caminho" name="nov_imagem_destaque_caminho" class="form-control" autocomplete="off" accept=".jpg">
                        </div>
                        
                        <div class="form-group col-3">
                            <label for="nov_ativa">Ativa</label>
                            <select id="nov_ativa" name="nov_ativa" class="form-control">
                                <option <?= ($acao == 'atualizar' AND $novidade->nov_ativa == 1) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ($acao == 'atualizar' AND $novidade->nov_ativa == 0) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>
                    </div>
                        
                    <div class="form-group input-group">
                        <label for="nov_texto">Texto</label>
                        <div id="summernote"><?= $acao == 'atualizar' ? $novidade->nov_texto : '' ?></div>
                    </div>

                </div>

            </form>

            <div class="card-footer">
                <div class="float-right">
                    <button type="button" id="btn-form-go" class="btn btn-success"><?= $acao == 'atualizar' ? 'Salvar' : 'Criar' ?></button>
                </div>
            </div>

        </div>

    </div>

</div>

<script src="<?= base_url('static/admin/js/summernote-bs4.js?v=1.1') ?>"></script>
<script src="<?= base_url('static/admin/js/summernote-image-attributes.js') ?>"></script>
<script src="<?= base_url('static/admin/js/replace-special-characters.js') ?>"></script>
<script src="<?= base_url('static/admin/js/novidades-form.js?v=1.1') ?>"></script>

<?php echo View('admin/general/footer'); ?>