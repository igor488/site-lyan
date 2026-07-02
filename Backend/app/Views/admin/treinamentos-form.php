<?php echo View('admin/general/header', ['css' => ['treinamentos-form', 'bootstrap-datepicker']]); ?>

<div class="admin-titulo">Treinamentos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( 'admin/treinamentos' ) ); ?>">Treinamentos</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> treinamento</li>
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
                <input type="hidden" id="acao-frm-treinamento" value="<?= $acao=='atualizar' ? 'atualizar' : 'cadastrar' ?>">
                <?php  if( $acao=='atualizar' ){  ?>
                <input type="hidden" name="tre_id" id="tre_id" value="<?= $id ?>">
                <?php  }  ?>

                <div class="card-header">
                    <h5 class="card-title"><?= $acao=='atualizar' ? 'Atualizar' : 'Novo' ?> treinamento</h5>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="tre_titulo">Título</label>
                        <input type="text" id="tre_titulo" name="tre_titulo" class="form-control" autocomplete="off" value="<?= $acao=='atualizar' ? $treinamento->tre_titulo : '' ?>" maxlength="200">
                    </div>

                    <div class="form-group">
                        <label for="tre_tipo">Tipo</label>
                        <select id="tre_tipo" name="tre_tipo" class="form-control">
                            <option <?= ( $acao=='atualizar' && $treinamento->tre_tipo=='Online' ) ? 'selected' : '' ?> value="Online">Online</option>
                            <option <?= ( $acao=='atualizar' && $treinamento->tre_tipo=='Aberto ao público' ) ? 'selected' : '' ?> value="Aberto ao público">Aberto ao público</option>
                            <option <?= ( $acao=='atualizar' && $treinamento->tre_tipo=='Para assistências técnicas' ) ? 'selected' : '' ?> value="Para assistências técnicas">Para assistências técnicas</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tre_descricao">Descrição</label>
                        <textarea name="tre_descricao" id="tre_descricao" class="form-control" rows="5" maxlength="1500"><?= $acao=='atualizar' ? $treinamento->tre_descricao : '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="tre_link_youtube">YouTube</label>
                        <input type="text" id="tre_link_youtube" name="tre_link_youtube" class="form-control" autocomplete="off" value="<?= $acao=='atualizar' ? $treinamento->tre_link_youtube : '' ?>" maxlength="500">
                    </div>

                    <div class="form-group">
                        <label for="tre_duracao_horas">Duração (em horas)</label>
                        <input type="text" id="tre_duracao_horas" name="tre_duracao_horas" class="form-control" autocomplete="off" value="<?= $acao=='atualizar' ? $treinamento->tre_duracao_horas : '' ?>" maxlength="200">
                    </div>

                    <div class="row">
                        <div class="form-group col-4">
                            <label for="tre_data">Data</label>
                            <input type="text" id="tre_data" name="tre_data" class="form-control" readonly autocomplete="off" value="<?= $acao=='atualizar' ? implode( '/', array_reverse( explode( '-', $treinamento->tre_data ) ) ) : '' ?>" maxlength="200">
                        </div>

                        <div class="form-group col-3">
                            <label for="tre_hora">Horário</label>
                            <select id="tre_hora" name="tre_hora" class="form-control">
                            <?php
                                for( $h=00; $h<=23; $h++ ){
                                    for( $min=0; $min<60; $min=$min+15 ){
                                        $horario = ( $h<10 ? '0' : '' ).$h.':'.( $min<10 ? '0' : '' ).$min;
                            ?>
                                        <option <?= ( $acao=='atualizar' && $treinamento->tre_horas==$horario ) ? 'selected' : ( $acao=='cadastrar' && $horario=='14:00' ) ?> value="<?= $horario ?>"><?= $horario ?></option>
                            <?php
                                    }
                                }
                            ?>
                            </select>
                        </div>
    
                        <div class="form-group col-5">
                            <label for="tre_ativo">Ativo</label>
                            <select id="tre_ativo" name="tre_ativo" class="form-control">
                                <option <?= ( $acao=='atualizar' && $treinamento->tre_ativo==1 ) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ( $acao=='atualizar' && $treinamento->tre_ativo==0 ) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="card-header">
                    <h5 class="card-title">Produtos relacionados</h5>
                </div>
                <div class="card-body pb-0">
                    <div class="form-group">
                        <select id="db-produtos" class="form-control">
                            <option value="-1"></option>
                            <?php  foreach( $db_produtos AS $prod ){  ?>
                            <option value="<?= $prod->pro_id ?>"><?= $prod->pro_nome ?></option>
                            <?php  }  ?>
                        </select>
                    </div>
                    <div>
                        <ul class="produtos-relacionados">
                            <?php if($acao == 'atualizar'): ?>
                                <?php foreach( $treinamento->produtos_relacionados as $proRela ): ?>
                                <li pro_id="<?= $proRela->pro_id ?>"><?= $proRela->pro_nome ?><img src="<?= base_url( 'static/admin/images/icon-delete.png' ) ?>" data-toggle="tooltip" title="Deletar"></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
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

<script src="<?= base_url('static/js/bootstrap-datepicker.min.js') ?>"></script>
<script src="<?= base_url('static/js/bootstrap-datepicker.pt-BR.min.js') ?>"></script>
<script src="<?= base_url('static/admin/js/treinamentos-form.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>