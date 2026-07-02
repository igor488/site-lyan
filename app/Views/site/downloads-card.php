<div class="col-sm-6 col-md-4 col-lg-3 mb-4">
    <div class="card">
    
        <?php

            $ext = '';

            if(!empty($arquivo->arq_caminho_arquivo) and strpos($arquivo->arq_caminho_arquivo, '.') !== false){
                $f = pathinfo($arquivo->arq_caminho_arquivo);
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

            if($arquivo->caminho == 'youtube_produto'){
                $extTipo = 'video';
            }

        ?>
        
        <div class="card-header">
            <img src="<?= base_url('/static/images/icons/'.$extTipo.'.png') ?>">
            <?= $arquivo->arq_titulo ?>
        </div>
        
        <?php if($extTipo=='imagem'): ?>
            <img class="card-img-top" src="<?= base_url('/arquivos/'.$arquivo->caminho.'/thumbs/'.$arquivo->arq_caminho_arquivo) ?>">
        <?php endif; ?>

        <div class="card-body p-2">

            <?php if(isset($arquivo->pro_descontinuado) and $arquivo->pro_descontinuado==1): ?>
                <div class="produto-descontinuado">
                    <strong>Atenção: Produto descontinuado!</strong>
                </div>
            <?php endif; ?>

            <?php if(!empty($ext)): ?>
                <div class="formato-arquivo">
                    <strong>Formato:</strong> <?= $ext ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($arquivo->arq_tamanho_bytes)): ?>
                <div class="tamanho-arquivo">
                    <strong>Tamanho:</strong> <?= number_to_size($arquivo->arq_tamanho_bytes) ?>
                </div>
            <?php endif; ?>

            <?php if($arquivo->caminho == 'youtube_produto'): ?>
                <div class="link-produto">
                    <a href="<?= base_url('/produtos/'.$arquivo->pro_slug) ?>">Ver produto</a>
                </div>
            <?php endif; ?>

        </div>

        <div class="card-footer text-center p-2">

            <?php if(!empty($arquivo->arq_link_youtube)): ?>
                <a href="<?= $arquivo->arq_link_youtube ?>" class="btn btn-sm btn-download my-1 my-sm-0 mr-xl-2 mb-md-2 mb-xl-0 " target="_blank"><img src="<?= base_url('/static/images/icons/youtube.png') ?>">YouTube</a>
            <?php endif; ?>
            
            <?php if(!in_array($arquivo->caminho,['youtube_produto'])): ?>

                <?php if(in_array($extTipo,['arquivo','video'])): ?>
                    <a href="<?= base_url('/arquivos/'.$arquivo->caminho.'/'.$arquivo->arq_caminho_arquivo) ?>" class="btn btn-sm my-1 my-sm-0 btn-download" target="_blank" download="<?= corrigeNomeArquivo($arquivo->arq_titulo).'.'.$ext ?>"><img src="<?= base_url('/static/images/icons/download.png') ?>">Download</a>
                <?php else: ?>
                    <a href="<?= base_url('/downloads/'.$arquivo->tipo_download.'/'.$arquivo->id.'/'.corrigeNomeArquivo($arquivo->arq_tipo_arquivo.' - '.$arquivo->arq_titulo).'.'.$ext) ?>" class="btn btn-sm my-1 my-sm-0 btn-download" target="_blank"><img src="<?= base_url('/static/images/icons/preview.png') ?>">Visualizar</a>
                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>
</div>