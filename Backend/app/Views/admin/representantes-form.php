<?php echo View('admin/general/header', ['css' => ['representantes-form']]); ?>

<div class="admin-titulo">Assistências e Vendedores</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( '/admin/representantes' ) ); ?>">Assistências e Vendedores</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao=='atualizar'?'Atualizar':'Nova' ?> assistência ou vendedor</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="d-flex justify-content-center">
        <div class="alert alert-danger ml-3 mr-3 mt-0" role="alert"></div>
    </div>

    <div class="d-flex justify-content-center h-100">

        <div class="card">

            <input type="hidden" id="acao-frm-representante" value="<?= $acao=='atualizar'?'atualizar':'cadastrar' ?>">
            <input type="hidden" id="arr_id" name="arr_id" value="<?= $acao=='atualizar'?$representante->arr_id:'' ?>">

            <div class="card-header">
                <h5 class="card-title"><?= $acao=='atualizar'?'Atualizar':'Nova' ?> assistência ou vendedor</h5>
            </div>

            <div class="card-body">
                
                <div class="form-group">
                    <label for="arr_nome">Nome</label>
                    <input type="text" id="arr_nome" class="form-control" autocomplete="off" value="<?= $acao=='atualizar'?$representante->arr_nome:'' ?>" maxlength="200">
                </div>

                <div class="form-group">
                    <label for="arr_tipo">Tipo</label>
                    <select id="arr_tipo" class="form-control">
                        <?php foreach(['Assistência','Vendedor'] as $tipo): ?>
                            <option <?= ( $acao=='atualizar' && $tipo==$representante->arr_tipo )?'selected':'' ?> value="<?= $tipo ?>"><?= $tipo ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="arr_endereco">Endereço</label>
                    <input type="text" id="arr_endereco" class="form-control" autocomplete="off" value="<?= $acao=='atualizar'?$representante->arr_endereco:'' ?>" maxlength="500">
                </div>

                <div class="form-group">
                    <label for="arr_cep">CEP</label>
                    <input type="text" id="arr_cep" class="form-control" autocomplete="off" value="<?= $acao=='atualizar'?$representante->arr_cep:'' ?>" maxlength="30">
                </div>

                <div class="form-group">
                    <label for="arr_id_cidade">Cidade</label>
                    <select id="arr_id_cidade" class="form-control">
                        <?php  foreach( $db_cidades as $cidade ):  ?>
                        <option <?= ( $acao=='atualizar' && $cidade->cid_id==$representante->arr_id_cidade )?'selected="true"':'' ?> value="<?= $cidade->cid_id ?>"><?php echo( $cidade->cid_nome.' - '.$cidade->cid_estado_uf ); ?></option>
                        <?php  endforeach;  ?>
                    </select>
                </div>

                <div class="row">
                    <div class="form-group col-6">
                        <label for="arr_geo_latitude">Latitude</label>
                        <input type="text" id="arr_geo_latitude" class="form-control" autocomplete="off" value="<?= $acao=='atualizar'?$representante->arr_geo_latitude:'' ?>" maxlength="12">
                    </div>
                    <div class="form-group col-6">
                        <label for="arr_geo_longitude">Longitude</label>
                        <input type="text" id="arr_geo_longitude" class="form-control" autocomplete="off" value="<?= $acao=='atualizar'?$representante->arr_geo_longitude:'' ?>" maxlength="12">
                    </div>
                </div>

            </div>

            <div class="card-header">
                <div class="row">
                    <h5 class="card-title col-4">Contatos</h5>
                    <div id="btns-contatos" class="col-8 d-flex justify-content-end">
                        <button tipo="Telefone" class="btn btn-outline-primary btn-sm mr-2">+ Telefone</button>
                        <button tipo="Celular" class="btn btn-outline-dark btn-sm mr-2">+ Celular</button>
                        <button tipo="WhatsApp" class="btn btn-outline-success btn-sm mr-2">+ WhatsApp</button>
                        <button tipo="E-mail" class="btn btn-outline-info btn-sm mr-1">+ E-mail</button>
                    </div>
                </div>
            </div>

            <div class="card-body lista-contatos">
                <?php
                    if($acao=='atualizar')
                    {
                        foreach( $representante->arr_contatos AS $tipoContato => $lista ):
                            foreach( $lista AS $valor ):
                                echo( View( 'admin/representantes-form-contato', [ 'edit'=>true, 'tipo'=>$tipoContato, 'value'=>$valor ] ) );
                            endforeach;
                        endforeach;
                    }
                ?>
            </div>

            <div class="card-footer pt-0">
                <div class="form-group float-right btn-group">
                    <button type="button" id="btn-form-go" class="btn btn-success"><?= $acao=='atualizar'?'Salvar':'Criar' ?></button>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modelo de contato -->
<div id="modelo-contato" class="d-none">
    <div>
        <?php echo View('admin/representantes-form-contato', ['edit' => false]); ?>
    </div>
</div>
<!-- Fim Modelo de contato -->

<script src="<?= base_url('static/admin/js/representantes-form.js?v=1.1') ?>"></script>

<?php echo View('admin/general/footer'); ?>