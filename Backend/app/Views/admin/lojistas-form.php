<?php echo View('admin/general/header', ['css' => ['lojistas-form']]); ?>

<div class="admin-titulo">Lojistas</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?= base_url( 'admin/lojistas' ); ?>">Lojistas</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao=='atualizar'?'Atualizar lojista':'Novo lojista' ?></li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="row justify-content-center">

        <div class="card lojistas-card-form">
            <div class="card-body">
                <h5 class="card-title"><?= $acao=='atualizar'?'Atualizar lojista':'Novo lojista' ?></h5>
                <form id="form-lojistas">

                    <input type="hidden" name="acao" value="<?= $acao ?>">
                    <input type="hidden" name="id" value="<?= $acao=='atualizar'?$id:null ?>">

                    <div class="form-group">
                        <label for="loj_nome_fantasia">Nome fantasia</label>
                        <input type="text" class="form-control" id="loj_nome_fantasia" name="loj_nome_fantasia" autocomplete="off" value="<?php echo($form->loj_nome_fantasia ?? ''); ?>" maxlength="200">
                    </div>

                    <div class="form-group">
                        <label for="loj_razao_social">Razão social</label>
                        <input type="text" class="form-control" id="loj_razao_social" name="loj_razao_social" autocomplete="off" value="<?php echo($form->loj_razao_social ?? ''); ?>" maxlength="200">
                    </div>

                    <div class="row">

                        <div class="form-group col-6">
                            <label for="loj_cnpj">CNPJ</label>
                            <input type="text" class="form-control" id="loj_cnpj" name="loj_cnpj" autocomplete="off" value="<?php echo($form->loj_cnpj ?? ''); ?>" maxlength="200">
                        </div>
                        
                        <div class="form-group col-6">
                            <label for="loj_id_cidade">Cidade</label>
                            <select id="loj_id_cidade" name="loj_id_cidade" class="form-control">
                                <?php foreach($db_cidades as $cidade): ?>
                                    <option <?= ($acao=='atualizar' && $cidade->cid_id==$form->loj_id_cidade) ? 'selected' : '' ?> value="<?= $cidade->cid_id ?>"><?php echo ($cidade->cid_nome.' - '.$cidade->cid_estado_uf); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    </div>

                    <div class="row">

                        <div class="form-group col-6">
                            <label for="loj_email">E-mail</label>
                            <input type="text" class="form-control" id="loj_email" name="loj_email" autocomplete="off" value="<?php echo($form->loj_email ?? ''); ?>" maxlength="200">
                        </div>
                        
                        <div class="form-group col-6">
                            <label for="loj_whatsapp">WhatsApp</label>
                            <input type="text" class="form-control" id="loj_whatsapp" name="loj_whatsapp" autocomplete="off" value="<?php echo($form->loj_whatsapp ?? ''); ?>" maxlength="100">
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="loj_auth_url">Site autorizado <span class="text-secondary small">(Comece sempre com https:// - http:// não é aceito) (Em branco: todos)</span></label>
                        <input type="text" class="form-control" id="loj_auth_url" name="loj_auth_url" autocomplete="off" value="<?php echo($form->loj_auth_url ?? ''); ?>" maxlength="200">
                    </div>

                    <div class="row">
                        
                        <div class="col-12 mb-2">Permissões</div>
                        
                        <div class="form-group form-check text-center col-4">
                            <input type="checkbox" class="form-check-input" id="loj_auth_dimensionamento" name="loj_auth_dimensionamento" <?php echo (isset($form) and $form->loj_auth_dimensionamento==1) ? 'checked' : ''; ?>>
                            <label for="loj_auth_dimensionamento">Dimensionamento</label>
                        </div>

                        <div class="form-group form-check text-center col-4">
                            <input type="checkbox" class="form-check-input" id="loj_auth_catalogo" name="loj_auth_catalogo" <?php echo (isset($form) and $form->loj_auth_catalogo==1) ? 'checked' : ''; ?>>
                            <label for="loj_auth_catalogo">Catálogo</label>
                        </div>

                        <div class="form-group form-check text-center col-4">
                            <input type="checkbox" class="form-check-input" id="loj_auth_produtos" name="loj_auth_produtos" <?php echo (isset($form) and $form->loj_auth_produtos==1) ? 'checked' : ''; ?> disabled>
                            <label for="loj_auth_produtos">Produtos</label>
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="loj_observacoes">Observações</label>
                        <textarea class="form-control" name="loj_observacoes" id="loj_observacoes" rows="4"><?php echo($form->loj_observacoes ?? ''); ?></textarea>
                    </div>

                    <?php if(isset($form->loj_token)): ?>

                        <div class="form-group">
                            <label for="loj_token">Token</label>
                            <input type="text" class="form-control text-center" id="loj_token" name="loj_token" autocomplete="off" value="<?php echo($form->loj_token ?? ''); ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label for="iframe-code-dimensionamento">Código fonte para o iframe de dimensionamento</label>
                            <textarea class="form-control" id="iframe-code-dimensionamento" rows="3" readonly><?= $codigos['dimensionamento'] ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="iframe-code-catalogo">Código fonte para o iframe de catálogo</label>
                            <textarea class="form-control" id="iframe-code-catalogo" rows="3" readonly><?= $codigos['catalogo'] ?></textarea>
                        </div>

                        <?php /*
                        <div class="form-group">
                            <label for="iframe-code-produtos">Código fonte para o iframe de Produtos</label>
                            <textarea class="form-control" id="iframe-code-produtos" rows="3" readonly><?= $codigos['produtos'] ?></textarea>
                        </div>
                        */
                        ?>

                    <?php endif; ?>

                    <div class="d-flex justify-content-center">
                        <div class="alert alert-danger ml-3 mr-3 mt-0" role="alert"></div>
                    </div>

                    <div class="form-group float-right btn-group">
                        <button id="btn-form-go" class="btn btn-success">
                            <?= $acao=='atualizar'?'Salvar':'Criar lojista' ?>
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

</div>

<script src="<?= base_url('static/js/jquery.mask.min.js') ?>"></script>
<script src="<?= base_url('static/admin/js/lojistas-form.js?v=1.0'.ENVIRONMENT_CACHE_HELPER) ?>"></script>

<?php echo View('admin/general/footer'); ?>