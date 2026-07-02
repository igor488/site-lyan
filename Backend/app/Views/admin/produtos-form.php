<?php echo View('admin/general/header', ['css' => ['produtos-form','summernote-bs4']]); ?>

<div class="admin-titulo">Produtos</div>

<div class="bread-crumb">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Administração</li>
            <li class="breadcrumb-item"><a href="<?php echo( base_url( '/admin/produtos' ) ); ?>">Produtos</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> produto</li>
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
                <input type="hidden" id="acao-frm-produto" value="<?= $acao == 'atualizar' ? 'atualizar' : 'cadastrar' ?>">
                <?php  if( $acao=='atualizar' ){  ?>
                    <input type="hidden" name="produto_id" id="produto_id" value="<?php  echo( $id );  ?>">
                <?php  }  ?>

                <div class="card-header">
                    <h5 class="card-title"><?= $acao == 'atualizar' ? 'Atualizar' : 'Novo' ?> produto</h5>
                </div>

                <div class="card-body">

                    <div class="form-group">
                        <label for="pro_nome">Nome do produto</label>
                        <input type="text" id="pro_nome" name="pro_nome" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $produto->pro_nome : '' ?>" maxlength="200">
                    </div>

                    <div class="form-group row">

                        <div class="col-9">
                            <label for="pro_slug">Slug</label>
                            <input type="text" id="pro_slug" name="pro_slug" class="form-control" disabled autocomplete="off" value="<?= $acao == 'atualizar' ? $produto->pro_slug : '' ?>" maxlength="200">
                        </div>

                        <div class="col-3">
                            <label for="pro_ordem">Ordem</label>
                            <input type="number" min="-999999" max="999999" id="pro_ordem" name="pro_ordem" class="form-control text-center" value="<?= $acao == 'atualizar' ? $produto->pro_ordem : '0' ?>">
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="pro_meta_title">Meta Title do Produto</label>
                        <input type="text" id="pro_meta_title" name="pro_meta_title" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $produto->pro_meta_title : '' ?>" maxlength="55">
                    </div>

                    <div class="form-group row">
                        <div class="col-8">
                            <label for="pro_link_youtube">YouTube</label>
                            <input type="text" id="pro_link_youtube" name="pro_link_youtube" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $produto->pro_link_youtube : '' ?>" maxlength="200">
                        </div>
                        <div class="col-4">
                            <label for="pro_link_youtube_listar">Listar link em downloads</label>
                            <select id="pro_link_youtube_listar" name="pro_link_youtube_listar" class="form-control">
                                <option <?= ($acao == 'atualizar' and $produto->pro_link_youtube_listar == 1) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ($acao == 'atualizar' and $produto->pro_link_youtube_listar == 0) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group row">

                        <div class="col-3">
                            <label for="pro_ativo">Ativo</label>
                            <select id="pro_ativo" name="pro_ativo" class="form-control">
                                <option <?= ($acao == 'atualizar' and $produto->pro_ativo == 1) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ($acao == 'atualizar' and $produto->pro_ativo == 0) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>

                        <div class="col-3">
                            <label for="pro_destaque">Destaque</label>
                            <select id="pro_destaque" name="pro_destaque" class="form-control">
                                <option <?= ($acao == 'atualizar' and $produto->pro_destaque == 0) ? 'selected' : '' ?> value="0">Não</option>
                                <option <?= ($acao == 'atualizar' and $produto->pro_destaque == 1) ? 'selected' : '' ?> value="1">Sim</option>
                            </select>
                        </div>

                        <div class="col-3">
                            <label for="pro_exibe_dimensionamento">Exibe dimensionamento</label>
                            <select id="pro_exibe_dimensionamento" name="pro_exibe_dimensionamento" class="form-control">
                                <option <?= ($acao == 'atualizar' and $produto->pro_exibe_dimensionamento == 1) ? 'selected' : '' ?> value="1">Sim</option>
                                <option <?= ($acao == 'atualizar' and $produto->pro_exibe_dimensionamento == 0) ? 'selected' : '' ?> value="0">Não</option>
                            </select>
                        </div>

                        <div class="col-3">
                            <label for="pro_descontinuado">Descontinuado</label>
                            <select id="pro_descontinuado" name="pro_descontinuado" class="form-control">
                                <option <?= ($acao == 'atualizar' and $produto->pro_descontinuado == 0) ? 'selected' : '' ?> value="0">Não</option>
                                <option <?= ($acao == 'atualizar' and $produto->pro_descontinuado == 1) ? 'selected' : '' ?> value="1">Sim</option>
                            </select>
                        </div>

                    </div>
                    
                </div>


                <div class="card-header">
                    <h5 class="card-title">Linha</h5>
                </div>

                <div class="card-body pb-0">
                    <div class="form-group">
                        <select id="pro_linha" name="pro_linha" class="form-control">
                            <option value="-1"></option>
                            <?php  foreach( $db_linhas as $line ):  ?>
                            <option value="<?= $line->linha_id ?>" <?php echo( ( $acao=='atualizar' && $line->linha_id==$produto->pro_id_linha ) ? 'selected="true"' : '' ); ?>><?= $line->linha_nome ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="card-header">
                    <h5 class="card-title">Descrição do produto</h5>
                </div>
                
                <div class="card-body">
                    <div class="input-group">
                        <div id="summernote"><?= $acao == 'atualizar' ? $produto->pro_descricao : '' ?></div>
                    </div>
                </div>

                <div class="card-header">
                    <h5 class="card-title">Dados para dimensionamento <span class="text-secondary small">(deixar em branco quando não aplicável)</span></h5>
                </div>
                
                <div class="card-body">
                    
                    <?php
                        $pressoes = [
                            'pm' => 
                                [
                                    'titulo' => 'Pressão Média',
                                    'slug' => 'pressao_media'
                                ],
                            'pa' => 
                                [
                                    'titulo' => 'Pressão Alta',
                                    'slug' => 'pressao_alta'
                                ],
                            'pma' => 
                                [
                                    'titulo' => 'Pressão Muito Alta',
                                    'slug' => 'pressao_muito_alta'
                                ]
                        ];
                    ?>
                        
                    <?php foreach($pressoes as $p_sigla => $p): ?>
                        <div class="form-group row">
                            <div class="col-12 font-weight-bold">
                                <?= $p['titulo'] ?>
                            </div>
                            
                            <div class="col-4">
                                <label for="<?= $p_sigla.'_min' ?>">Vazão mínima (L/h)</label>
                                <input type="number" id="<?= $p_sigla.'_min' ?>" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $jsonDimensionamento[$p['slug']]['min'] : '' ?>" min="0" maxlength="50" <?= $p_sigla == 'pm' ? 'disabled' : '' ?>>
                            </div>

                            <div class="col-4">
                                <label for="<?= $p_sigla.'_max' ?>">Vazão máxima (L/h)</label>
                                <input type="number" id="<?= $p_sigla.'_max' ?>" class="form-control" autocomplete="off" value="<?= $acao == 'atualizar' ? $jsonDimensionamento[$p['slug']]['max'] : '' ?>" min="0" maxlength="50" <?= $p_sigla == 'pm' ? 'disabled' : '' ?>>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>

                <div id="img-principal">

                    <div class="card-header">
                        <h5 class="card-title">Imagem principal do produto <span class="text-secondary small">(500px x 500px)</span></h5>
                    </div>
                    
                    <div class="card-body pb-0">

                        <div class="form-group row mb-0">

                            <div class="form-group col-2">
                                <?php   if( $acao == 'atualizar' ){   ?>
                                <img class="img-principal" src="<?php echo( base_url( 'arquivos/produtos/imagens/'.$produto->principal->img_caminho ) ); ?>" width="110" height="110">
                                <?php   }else{   ?>                            
                                <img class="img-principal" src="<?php echo( base_url( 'static/images/no-img.jpg' ) ); ?>" width="110" height="110">
                                <?php   }   ?>                            
                            </div>
                            
                            <div class="form-group col-10">
                                <label for="img_principal"><?= ($acao == 'atualizar') ? 'Substituir' : 'Enviar' ?> imagem principal</label>
                                <input type="file" id="img_principal" class="form-control" accept=".jpg" autocomplete="off">
                            </div>

                        </div>

                    </div>

                </div>
                
                <div id="img-outras" class="img-arq-produto">

                    <div class="card-header">
                        <div class="row p-0">
                            <h5 class="card-title col-8 pt-1">Outras imagens do produto <span class="text-secondary small">(500px x 500px)</span></h5>
                            <div class="col-4 d-flex justify-content-end">
                                <button type="button" tipo="imagem" class="btn btn-outline-success btn-sm mr-2">+ Adicionar imagem</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body pt-0">

                        <div class="form-group mb-0 pt-3 pb-3"></div>

                        <?php if(  $acao == 'atualizar' && count( $produto->imagens )  ): ?>
                            <div class="itens-cadastrados itens-cadastrados-imagens row m-auto pb-2">
                                <?php foreach( $produto->imagens AS $img ): ?>
                                    <div class="col-3">
                                        <div class="img-overlay">
                                            <?php  /* <div><img img_id="<?= $img->img_id ?>" src="<?= base_url('static/images/no-img.jpg') ?>" data-toggle="tooltip" title="Clique para excluir"></div>  */  ?>
                                            <div><img img_id="<?= $img->img_id ?>" src="<?= base_url( 'arquivos/produtos/imagens/'.$img->img_caminho ) ?>" data-toggle="tooltip" title="Clique para excluir" width="110" height="110"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>

                </div>

                <div id="prod-arquivos" class="img-arq-produto">
                
                    <div class="card-header">
                        <div class="row p-0">

                            <h5 class="card-title col-8 pt-1">Arquivos do produto</h5>
                            <div class="col-4 d-flex justify-content-end">
                                <button type="button" tipo="arquivo" class="btn btn-outline-success btn-sm mr-2">+ Adicionar arquivo</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body pb-0 pt-1">
                        
                        <div class="form-group mb-0 pt-2 pb-2"></div>

                        <?php if(  $acao == 'atualizar' && count( $produto->arquivos )  ): ?>
                        <div class="itens-cadastrados itens-cadastrados-arquivos row pb-4 pl-3 pr-3 mt-1">
                            <table class="w-100 table-striped">
                                <thead>
                                    <th>Tipo</th>
                                    <th>Listar</th>
                                    <th>Arquivo</th>
                                    <th>Tamanho</th>
                                    <th>Excluir</th>
                                </thead>
                                <tbody>
                                    <?php  foreach( $produto->arquivos as $arquivos ):  ?>
                                        <tr arq_id="<?= $arquivos->arq_id ?>">
                                            <td>
                                                <select class="form-control form-control-sm m-auto" autocomplete="off">
                                                    <?php  foreach( [ 'Manual', 'Guia', 'Catálogo', 'Folheto', 'Ficha técnica' ] AS $tipo ):  ?>
                                                        <option value="<?= $tipo ?>" <?= $tipo==$arquivos->arq_tipo_arquivo ? 'selected' : '' ?>><?= $tipo ?></option>
                                                    <?php  endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control form-control-sm m-auto" autocomplete="off">
                                                    <option value="1" <?= $arquivos->arq_lista_downloads==1 ? 'selected' : '' ?>>Sim</option>
                                                    <option value="0" <?= $arquivos->arq_lista_downloads==0 ? 'selected' : '' ?>>Não</option>
                                                </select>
                                            </td>
                                            <td>
                                                <a href="<?= base_url( 'arquivos/produtos/arquivos/'.$arquivos->arq_caminho ) ?>" target="_blank"><?= $arquivos->arq_caminho ?></a>
                                            </td>
                                            <td><?= number_to_size( $arquivos->arq_tamanho_bytes ) ?></td>
                                            <td>
                                                <img arq_id="<?= $arquivos->arq_id ?>" src="<?= base_url('static/admin/images/icon-delete.png') ?>" data-toggle="tooltip" title="Clique para excluir">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>

                    </div>

                </div>

                <div class="card-header">
                    <h5 class="card-title">Produtos relacionados</h5>
                </div>

                <div class="card-body pb-0">
                    <div class="form-group">
                        <select id="db-produtos" class="form-control">
                            <option value="-1"></option>
                            <?php foreach($db_produtos as $prodRel ): ?>
                            <option value="<?= $prodRel->pro_id ?>"><?= $prodRel->pro_nome ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <ul class="produtos-relacionados">
                            <?php  if( $acao == 'atualizar' ):  ?>
                                <?php  foreach( $produto->produtos_relacionados AS $prodRelSel ):  ?>
                                <li pro_id="<?= $prodRelSel->pro_id ?>"><?= $prodRelSel->pro_nome ?><img src="<?= base_url('static/admin/images/icon-delete.png') ?>" data-toggle="tooltip" title="Deletar"></li>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </ul>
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

<script src="<?= base_url('static/admin/js/summernote-bs4.js') ?>"></script>
<script src="<?= base_url('static/admin/js/replace-special-characters.js') ?>"></script>
<script src="<?= base_url('static/admin/js/produtos-form.js?v=1.2') ?>"></script>

<?php echo View('admin/general/footer'); ?>