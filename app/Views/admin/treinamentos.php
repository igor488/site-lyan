<?php echo View('admin/general/header', ['css' => ['treinamentos','datatables']]); ?>

<div class="admin-titulo">Treinamentos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Treinamentos</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/treinamentos/novo'); ?>" class="btn btn-success">Novo treinamento</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>YouTube</th>
                <th data-toggle="tooltip" title="Produtos relacionados">Produtos</th>
                <th>Tipo</th>
                <th>Data</th>
                <th>Duração</th>
                <th>Ativo</th>
                <th>Inscrições</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($treinamentos as $tre) : ?>
                <tr>
                    <td><?= $tre->tre_id ?></td>
                    <td class="tre_titulo"><?= $tre->tre_titulo ?></td>
                    <td>
                        <?php if( $tre->tre_tipo=='Aberto' ): ?>
                            <a href="<?= $tre->tre_link_youtube ?>" target="_blank">
                                <img src="<?= base_url( 'static/admin/images/icon-youtube.png' ) ?>" data-toggle="tooltip" title="Link: <?= $tre->tre_link_youtube ?>">
                            </a>
                        <?php else: ?>
                            ---
                        <?php endif; ?>
                    </td>
                    <?php
                        $proRel = '';
                        foreach( $tre->produtos_relacionados AS $prod )
                        {
                            $proRel .= $prod->pro_nome.'<br>';
                        }
                    ?>
                    <td data-toggle="tooltip" data-html="true" title="<?php echo( $proRel ); ?>">
                        <?= count( $tre->produtos_relacionados ) ?>
                        <div class="d-none"><?php echo( $proRel ); ?></div>
                    </td>
                    <td><?= $tre->tre_tipo ?></td>
                    <td>
                        <?php 
                            if( $tre->tre_tipo=='Aberto' )
                            {
                                echo( '---' );
                            }
                            else
                            {
                                echo( implode( '/', array_reverse( explode( '-', $tre->tre_data ) ) ) );
                            }
                        ?>
                    </td>
                    <td data-order="<?php echo( $tre->tre_tipo=='Aberto'?'':$tre->tre_duracao_horas ); ?>"><?php echo( $tre->tre_tipo=='Aberto'?'---':$tre->tre_duracao_horas.'h' ); ?></td>
                    <td><?php echo( $tre->tre_ativo==1?'Sim':'Não' ); ?></td>
                    <td>
                        <?php  if( $tre->tre_tipo=='Aberto' ){  ?>
                        ---
                        <?php  }else{  ?>
                        <a href="<?= base_url( '/admin/treinamentos/inscricoes/'.$tre->tre_id ) ?>"><?= $tre->qtd_inscricoes ?></a>
                        <?php  }  ?>
                    </td>
                    <td>
                        <a href="<?= base_url( '/admin/treinamentos/editar/'.$tre->tre_id ) ?>">
                            <img class="edit" src="<?= base_url( 'static/admin/images/icon-edit.png' ) ?>" data-toggle="tooltip" title="Editar">
                        </a>
                        <img class="delete" tre_id="<?= $tre->tre_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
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
                <h5 class="modal-title">Deletar treinamento #<span></span></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="spinner">
                <div class="d-flex justify-content-center pt-4 pb-1">
                    <div class="spinner-border text-danger" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="alert alert-danger ml-3 mr-3 mt-3 mb-0" role="alert"></div>
            <div class="modal-body">Deseja realmente deletar o <strong><span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url('static/admin/js/datatables.js') ?>"></script>
<script src="<?= base_url('static/admin/js/treinamentos.js') ?>"></script>

<?php echo View('admin/general/footer'); ?>