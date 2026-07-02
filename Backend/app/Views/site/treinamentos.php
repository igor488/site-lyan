<?php echo View('site/general/header', ['title' => 'Treinamentos', 'meta_title' => textoSite(43), 'css' => ['treinamentos']]); ?>

<main>

    <div class="treinamentos container my-3">

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1>Treinamentos</h1>

                <div id="video" class="col-12 pt-3 px-3"></div>

                <div class="col-12 mt-3">

                    <?php foreach($tiposTreinamentos as $nome => $treinamentos): ?>

                        <?php $online = ($nome=='Online'); ?>
                        
                        <h2><?= $open_only ? '' : $nome ?></h2>

                        <div class="row mt-3">

                            <?php if(count($treinamentos) == 0): ?>
                                <div class="col-12 mb-3 text-center">
                                    <?= 'Nenhum '.strtolower($nome).' cadastrado.' ?>
                                </div>
                            <?php endif; ?>

                            <?php foreach($treinamentos as $treinamento): ?>
                                
                                <div id="tre_id_<?= $treinamento->tre_id ?>" class="<?= $open_only ? 'col-12' : 'col-lg-6 col-xl-4' ?> mb-4 pb-2">
                                    <div class="card card-treinamento">

                                        <div class="card-header">
                                            <img src="<?= base_url('/static/images/icons/treinamento.png') ?>">
                                            <span><?= $treinamento->tre_titulo ?></span>
                                        </div>

                                        <div class="card-body py-2">

                                            <?php if(!$online): ?>
                                                <div class="data">Data: <span><?= date('d/m/Y', strtotime($treinamento->tre_data)) ?></span></div>
                                                <?php if(!empty($treinamento->tre_horas)): ?>
                                                    <div class="horario">Horário: <span><?= date('H:i', strtotime($treinamento->tre_horas)) ?></span></div>
                                                <?php endif; ?>
                                            <?php endif; ?>

                                            <?= $treinamento->tre_descricao ?>

                                            <?php if(!$online): ?>
                                                <div class="duracao">Duração: <?php
                                                    if($treinamento->tre_duracao_horas < 1){
                                                        echo number_format($treinamento->tre_duracao_horas / 60,0,',','.') .' min';
                                                    } else {
                                                        echo number_format($treinamento->tre_duracao_horas,0,',','.') . 'h';
                                                    }
                                                ?></div>
                                            <?php endif; ?>

                                            <?php if(isset($produtosRelacionados[$treinamento->tre_id])): ?>
                                                <hr class="my-2">

                                                <div class="produtos-relacionados">

                                                    <?= count($produtosRelacionados[$treinamento->tre_id])==1 ? 'Produto relacionado:' : 'Produtos relacionados:' ?>

                                                    <ul>
                                                        <?php foreach($produtosRelacionados[$treinamento->tre_id] as $produto): ?>
                                                            <li>
                                                                <a href="<?= base_url('/produtos/'.$produto->pro_slug) ?>" target="_blank"><?= $produto->pro_nome ?></a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                            
                                                </div>

                                            <?php endif; ?>

                                        </div>

                                        <?php
                                            $linkVideo = str_replace(['https://youtu.be/','https://www.youtube.com/watch?v='],'https://www.youtube.com/embed/',$treinamento->tre_link_youtube);
                                            $linkVideo = preg_replace('/(&.*)$/i','',$linkVideo);
                                        ?>

                                        <div class="card-footer text-right py-2 pr-2">
                                            <button class="btn btn-sm <?= $online ? 'btn-aberto' : 'btn-inscricao' ?>" treinamento-tipo="<?= strtolower($treinamento->tre_tipo) ?>" <?= $online ? 'video-url="'.$linkVideo.'"' : 'treinamento-id="'.$treinamento->tre_id.'"' ?>>
                                                <?= $online ? 'Assistir agora' : 'Inscrever-se' ?>
                                            </button>
                                        </div>

                                    </div>
                                </div>
                                
                            <?php endforeach; ?>
                        </div>

                    <?php endforeach; ?>

                </div>

            </div>
        </div>

        <div id="rowa-inscricao-form" class="jumbotron py-3">

            <h3 class="text-center">Inscrição para treinamento <span class="nome-tipo-treinamento"></span></h3>
            <h5 class="text-center"></h5>

            <div class="row mt-0">
                <div class="col-12">

                    <input type="hidden" id="treinamento-id" value="">

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="nome" class="font-weight-bold">Nome</label>
                            <input type="text" id="nome" class="form-control" autocomplete="off">
                        </div>

                        <?php if(!$open_only): ?>
                            <div class="form-group col-md-6">
                                <label for="rg">RG</label>
                                <input type="text" id="rg" class="form-control" autocomplete="off">
                            </div>
                        <?php endif; ?>

                        <div class="form-group col-md-6">
                            <label for="email" class="font-weight-bold">E-mail</label>
                            <input type="email" id="email" class="form-control" autocomplete="off">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telefone" class="font-weight-bold">Telefone</label>
                            <input type="text" id="telefone" class="form-control" autocomplete="off">
                        </div>

                        <div class="form-group col-md-6">
                            <label for="empresa">Empresa</label>
                            <input type="text" id="empresa" class="form-control" autocomplete="off">
                        </div>

                        <?php if(!$open_only): ?>
                            <div class="form-group col-md-6">
                                <label for="cnpj">CNPJ</label>
                                <input type="text" id="cnpj" class="form-control" autocomplete="off">
                            </div>
                        <?php endif; ?>

                    </div>

                    <div id="alert-inscricao-erro" class="alert alert-danger"></div>
                    <div id="alert-inscricao-success" class="alert alert-success"></div>

                    <div class="row">
                        <div class="col-12 text-center">
                            <button id="rowa-inscricao-envia" class="btn btn-success">
                                <div class="spinner-border spinner-border-sm mb-1 mr-2" role="status"></div>
                                Enviar inscrição
                            </button>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => ['treinamentos']]); ?>

<?php if($open_only): ?>
    <script>
        $(document).ready(() => {
            setTimeout(() => {
                $('.btn-inscricao').eq(0).trigger('click');
            }, 500);
        });
    </script>
<?php endif; ?>