<?php echo View('admin/general/header', ['css' => ['arquivos','datatables']]); ?>

<div class="admin-titulo">Arquivos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item active" aria-current="page">Arquivos</li>
        </ol>
    </nav>
</div>

<div class="admin-content">

    <div class="div-btn-novo">
        <a href="<?= base_url('admin/arquivos/novo'); ?>" class="btn btn-success">Novo arquivo</a>
    </div>

    <table class="table table-hover table-striped dataTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Downloads</th>
                <th>Categoria</th>
                <th>Grupo</th>
                <th>YouTube</th>
                <th>Arquivo</th>
                <th>Tamanho</th>
                <th>Data cadastro</th>
                <th>Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php  foreach( $arquivos AS $arq ):  ?>
                <tr>
                    <td><?= $arq->arq_id ?></td>

                    <td class="arq_titulo"><?= $arq->arq_titulo ?></td>
                    
                    <td data-sort="<?= $arq->total_downloads ?>"><?= empty($arq->total_downloads) ? '---' : $arq->total_downloads ?></td>

                    <td><?= $arq->arq_categoria ?></td>
                    
                    <td><?= $arq->arq_agrupamento ? $arq->arq_agrupamento : '-' ?></td>
                    
                    <td>
                        <?php  if( $arq->arq_categoria=='Vídeos' && !empty( $arq->arq_link_youtube ) ):  ?>
                        <a href="<?= $arq->arq_link_youtube ?>" target="_blank">
                            <img src="<?= base_url( 'static/admin/images/icon-youtube.png' ) ?>" data-toggle="tooltip" title="<?= $arq->arq_link_youtube ?>" width="24" />
                        </a>
                        <?php  else:  ?>
                        -
                        <?php  endif;  ?>
                    </td>

                    <td>
                        <?php
                            $ext = array_reverse( explode( '.', $arq->arq_caminho_arquivo ) );
                            $ext = $ext[ 0 ];
                        ?>
                        <a href="<?= base_url( 'arquivos/downloads/'.$arq->arq_caminho_arquivo ) ?>" target="_blank">
                            <img src="<?= base_url( 'static/images/file-icons/'.$ext.'.png' ) ?>" data-toggle="tooltip" title="<?= base_url( 'arquivos/downloads/'.$arq->arq_caminho_arquivo ) ?>" width="24" />
                        </a>
                    </td>

                    <td><?= number_to_size( $arq->arq_tamanho_bytes ) ?></td>

                    <td><?= date( 'd/m/Y H:i:s', strtotime( $arq->arq_data_inserido ) ) ?></td>

                    <td>
                        <a href="<?= base_url( '/admin/arquivos/editar/'.$arq->arq_id ) ?>">
                            <img class="edit" src="<?= base_url( 'static/admin/images/icon-edit.png' ) ?>" data-toggle="tooltip" title="Editar">
                        </a>
                        <img class="delete" arq_id="<?= $arq->arq_id ?>" src="<?= base_url( 'static/admin/images/icon-delete.png' ); ?>" data-toggle="tooltip" title="Excluir">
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
                <h5 class="modal-title">Deletar arquivo #<span></span></h5>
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
            <div class="modal-body">Deseja realmente deletar o arquivo <strong><span></span></strong> do banco de dados?</div>
            <div class="modal-footer btn-group" role="group">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button id="btn-delete-ok" type="button" class="btn btn-danger">Deletar</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim Modal delete -->

<script src="<?= base_url( 'static/admin/js/datatables.js' ) ?>"></script>
<script src="<?= base_url( 'static/admin/js/arquivos.js?v=1.1' ) ?>"></script>

<?php echo View( 'admin/general/footer' ); ?>