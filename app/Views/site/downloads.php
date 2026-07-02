<?php echo View('site/general/header', ['title' => 'Downloads', 'meta_title' => textoSite(49), 'css' => ['downloads']]); ?>

<main>

    <div class="downloads container my-3">

        <div class="row my-3 px-2">
            <div class="col-12">
                <h1 class="mb-1">Downloads</h1>
                <h6 class="mb-4">Clique em cada título para exibir os arquivos</h6>

                <?php
                    $tipos = [
                        [
                            'descricao' => 'Logotipo',
                            'itens' => $logotipos
                        ],
                        [
                            'descricao' => 'Vídeos',
                            'itens' => $videos
                        ],
                        [
                            'descricao' => 'Catálogo',
                            'itens' => $catalogos
                        ],
                        [
                            'descricao' => 'Fichas técnicas',
                            'itens' => $fichasTecnicas
                        ],
                        [
                            'descricao' => 'Manuais',
                            'itens' => $manuais
                        ],
                        [
                            'descricao' => 'Guias',
                            'itens' => $guias
                        ],
                        [
                            'descricao' => 'Campanhas',
                            'itens' => $campanhas
                        ],
                        [
                            'descricao' => 'Lançamentos',
                            'itens' => $lancamentos
                        ],
                        [
                            'descricao' => 'Folhetos',
                            'itens' => $folhetos
                        ]
                    ];
                ?>

                <?php foreach($tipos as $tipo): ?>

                    <?php
                        $total = count($tipo['itens']);
                        if($total == 0)
                            continue;
                    ?>

                    <div class="row mb-4">

                        <h2 class="col-12 titulo-downloads">
                            <?= $tipo['descricao'] ?><div class="num-arquivos"><?= $total.' arquivo'.($total>1?'s':'') ?></div>
                        </h2>
                        
                        <div class="row col-12 mt-3 p-0 m-0 lista-downloads">

                            <?php foreach($tipo['itens'] as $item): ?>

                                <?php echo View('site/downloads-card', ['arquivo' => $item]); ?>
                                
                            <?php endforeach; ?>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => ['downloads']]); ?>