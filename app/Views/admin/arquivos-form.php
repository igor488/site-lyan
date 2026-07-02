<?php echo View('admin/general/header', ['css' => ['arquivos-form', 'bootstrap-datepicker']]); ?>

<div class="admin-titulo">Arquivos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( 'admin/arquivos' ) ); ?>">Arquivos</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> arquivo</li>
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

                <input type="hidden" id="acao-frm-arquivo" value="<?= $acao == 'atualizar' ? 'atualizar' : 'cadastrar' ?>">
                <?php  if( $acao=='atualizar' ){  ?>
                <input type="hidden" name="arq_id" id="arq_id" value="<?= $id ?>">
                <?php  }  ?>

                <div class="card-header">
                    <h5 class="card-title"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> arquivo</h5>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="arq_titulo">Título</label>
                        <input type="text" id="arq_titulo" name="arq_titulo" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $arquivo->arq_titulo : '' ?>" maxlength="200">
                    </div>

                    <div class="form-group">
                        <label for="arq_categoria">Tipo</label>
                        <select id="arq_categoria" name="arq_categoria" class="form-control" <?= $acao == 'atualizar' ? 'disabled' : '' ?>>
                            <?php
                                $listaCategorias = ['Campanhas', 'Lançamentos', 'Logotipos', 'Catálogos', 'Folhetos', 'Vídeos', 'Ficha técnica', 'Manual de instalação', 'Guia de instalação'];
                                sort($listaCategorias);
                                foreach($listaCategorias as $categoria):
                            ?>
                                <option <?= ( $acao=='atualizar' && $arquivo->arq_categoria==$categoria ) ? 'selected' : '' ?> value="<?= $categoria ?>"><?= $categoria ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <?php /*
                <div class="card-header div-agrupamento">
                    <h5 class="card-title">Agrupamento</h5>
                </div>

                <div class="card-body div-agrupamento">

                    <div class="row">

                        <div class="form-group col-6">
                            <label for="arq_agrupamento">Nome do agrupamento</label>
                            <input type="text" id="arq_agrupamento" name="arq_agrupamento" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $arquivo->arq_agrupamento : '' ?>" maxlength="200">
                        </div>
                        
                        <div class="form-group col-6">
                            <label for="agrupamentos_referencia">Agrupamentos existentes</label>
                            <select id="agrupamentos_referencia" class="form-control">
                                <option></option>
                                <?php  foreach( $db_agrupamentos AS $agrupamento ):  ?>
                                <option <?= ( $acao=='atualizar' && $arquivo->arq_agrupamento==$agrupamento->arq_agrupamento ) ? 'selected' : '' ?> value="<?= $agrupamento->arq_agrupamento ?>"><?= $agrupamento->arq_agrupamento ?></option>
                                <?php  endforeach;  ?>
                            </select>
                        </div>

                    </div>

                </div>
                */ ?>

                <div class="card-header">
                    <h5 class="card-title">Arquivo</h5>
                </div>

                <div class="card-body">
                    
                    <div id="div-input-video" class="form-group">
                        <label for="arq_link_youtube">YouTube</label>
                        <input type="text" id="arq_link_youtube" name="arq_link_youtube" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $arquivo->arq_link_youtube : '' ?>" maxlength="500">
                    </div>

                    <div class="form-group">
                        <label for="arq_titulo">Arquivo</label>
                        <input type="file" id="arq_arquivo" name="arq_arquivo" class="form-control" autocomplete="off">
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

<script src="<?= base_url('static/admin/js/arquivos-form.js') ?>"></script>

<?php echo View( 'admin/general/footer' ); ?>