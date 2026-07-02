<?php
    echo View('site/general/header',
        [
            'title' => $produto->pro_nome,
            'title_prefix_supress' => true,
            'meta_title' => $produto->pro_meta_title,
            'css' => ['produtos']
        ]
    );
?>

<main>

    <div class="produtos container my-3">

        <?php
        echo View('site/general/breadcrumb', ['breadcrumb' => [
            'Produtos' => base_url('/produtos'),
            $produto->linha_nome => base_url('/linhas/' . $produto->linha_slug),
            $produto->pro_nome => '',
        ]]);
        ?>

        <article>

            <div class="row my-3 px-2 lista-produtos">
                <div class="col-12">
                    <h1><?= $produto->pro_nome ?></h1>

                    <div class="row">

                        <div class="col-12 mb-1">
                            <h4><?= $produto->linha_nome ?></h4>
                        </div>

                    </div>

                </div>
            </div>

            <div class="row my-4 pb-2">

                <div class="col-sm-12 col-md-6 mb-4 mb-md-0 img-produto">
                    <div>
                        <img id="img-produto" src="<?= base_url('/arquivos/produtos/imagens/' . $produto->img_caminho) ?>" alt="<?= $produto->pro_nome ?>">
                    </div>

                    <?php if(count($imagens) > 1): ?>
                    
                        <div class="miniaturas pt-3">
                            <?php foreach($imagens as $imagem): ?>
                                <img src="<?= base_url('/arquivos/produtos/imagens/'.$imagem->img_caminho) ?>" alt="<?= $produto->pro_nome ?>">
                            <?php endforeach; ?>
                        </div>

                    <?php endif; ?>

                    <?php if(count($downloads) > 0): ?>

                        <div class="mt-4 pt-1">
                            <h5>Downloads</h5>
                            <hr>
                            <?php foreach($downloads as $download): ?>
                                <?php
                                    $ext = '';

                                    if(!empty($download->arq_caminho) and strpos($download->arq_caminho, '.') !== false){
                                        $f = pathinfo($download->arq_caminho);
                                        $ext = strtolower($f['extension']);
                                    }

                                    switch($ext){
                                        case 'jpg':
                                        case 'jpeg':
                                        case 'png':
                                        case 'tiff':
                                            $extTipo = 'imagem';
                                            break;

                                        case 'mp4':
                                        case 'mov':
                                        case 'wmv':
                                        case 'avi':
                                            $extTipo = 'video';
                                            break;

                                        case 'pdf':
                                            $extTipo = 'pdf';
                                            break;

                                        default:
                                            $extTipo = 'arquivo';
                                            break;
                                    }
                                ?>
                                <div class="download">
                                    <a href="<?= base_url('/downloads/produtos/'.$download->arq_id.'/'.corrigeNomeArquivo($download->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext)) ?>" target="_blank"><img src="<?= base_url('/static/images/icons/'.$extTipo.'.png') ?>"><?= $download->arq_tipo_arquivo.' - '.$produto->pro_nome.'.'.$ext ?></a>
                                    <div class="tamanho-arquivo"><?= number_to_size($download->arq_tamanho_bytes) ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php endif; ?>

                    <?php if(count($treinamentos) > 0): ?>

                        <div class="mt-4 pt-1">
                            <h5>Treinamentos</h5>
                            <hr>
                            <?php foreach($treinamentos as $treinamento): ?>
                                <div class="treinamento-item">
                                    <a href="<?= base_url('/treinamentos?id='.$treinamento->tre_id) ?>" target="_blank"><?= $treinamento->tre_titulo ?></a>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="col-sm-12 col-md-6 produto-descricao">

                    <div class="col-12 mb-1 text-center">
                        <a class="btn" href="https://api.whatsapp.com/send?phone=5511984440312&text=<?= urlencode('Contato via site - Quero falar sobre o produto '.$produto->pro_nome) ?>" target="_blank">Quero falar com a ROWA sobre este produto</a>
                    </div>

                    <?php if($produto->pro_exibe_dimensionamento): ?>
                        <div class="col-12 mt-1 mb-3 text-center">
                            <a class="btn btn-getbim" href="http://rowa.getbim.com.br/Login" target="_blank">Acesse GetBIM e faça download do desenho técnico</a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="descricao">
                        <?php if($produto->pro_descontinuado == 1): ?>
                            <div class="pro-descontinuado">
                                Atenção: Este produto está descontinuado!
                            </div>
                        <?php endif; ?>
                        <?= $produto->pro_descricao ?>
                    </div>

                    <?php if(count($produtosRelacionados) > 0): ?>

                        <div class="produtos-relacionados">
                            <div class="mt-4 pt-1">
                                <h5>Produtos relacionados</h5>
                                <hr>
                            </div>

                            <div>
                                <?php foreach($produtosRelacionados as $pr): ?>
                                    <div class="download">
                                        <a href="<?= base_url('/produtos/'.$pr->pro_slug) ?>"><?= $pr->pro_nome ?></a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <?php if(!empty($produto->pro_link_youtube)): ?>

                <?php
                    $linkVideo = str_replace(['https://youtu.be/','https://www.youtube.com/watch?v='],'https://www.youtube.com/embed/',$produto->pro_link_youtube);
                    $linkVideo = preg_replace('/(&.*)$/i','',$linkVideo);
                ?>

                <div class="mt-4 pt-1">
                    <h5>Vídeo</h5>
                    <hr>
                </div>

                <div class="row video px-3 pt-2 pb-2">
                    <div class="col-12">
                        <iframe src="<?= $linkVideo ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>

            <?php endif; ?>

        </article>

    </div>

    <?php echo View('site/produtos-destaques', ['destaques' => $destaques]); ?>

</main>

<?php echo View('site/general/footer', ['js' => ['produtos-exibe']]); ?>