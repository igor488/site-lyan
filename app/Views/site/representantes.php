<?php
    echo View('site/general/header',
        [
            'title' => ($tipo_pagina == 'assistencias' ? 'Assistências' : 'Vendedores'),
            'meta_title' => ($tipo_pagina == 'assistencias' ? textoSite(45) : textoSite(46)),
            'css' => ['intlTelInput.min', 'representantes']
        ]
    );
?>

<main>

    <div class="representantes container my-3">

        <div class="row mt-3 mb-1 px-2">

            <div class="col-12">

                <h1><?= $tipo_pagina == 'assistencias' ? 'Assistências técnicas autorizadas' : 'Vendedores' ?></h1>

                <div class="row">
                    <div class="pt-2 mb-0 px-4 text-justify">
                        <?= textoSite($tipo_pagina == 'assistencias' ? 16 : 29) ?>
                    </div>
                </div>

                <?php if($tipo_pagina == 'assistencias'): ?>

                    <div class="row">
                        <div class="pt-2 mb-4 px-4 text-center w-100">
                            <h4 class="mb-2 ml-0 pl-0">Conheça também nosso plano de troca</h4>
                            <div class="d-flex justify-content-center">
                                <iframe width="560" height="315" src="https://www.youtube.com/embed/AlvQjatWygM?si=BDAiLuNteYxmRcUZ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>

                <?php endif; ?>

                <div class="row pt-0 mt-0 mb-2 pb-2">
                    <div class="col-12 text-center">
                        <a class="btn" href="<?= textoSite(15) ?>" target="_blank" rel="noopener">
                            <?= textoSite(14) ?>
                        </a>
                    </div>
                </div>

                <?php if($tipo_pagina == 'assistencias'): ?>

                    <div id="busca-cep" class="jumbotron py-2 mb-3">
                        <div class="row">
                            <div class="col-12 col-lg-6 text-center text-lg-left">
                                <h3 class="m-0">Buscar assistência mais próxima</h3>
                            </div>
                            <div class="col-12 col-lg-6 mt-3 mt-lg-0 mb-1 mb-lg-0">
                                <div class="row">
                                    <div class="input-group col-12 d-flex justify-content-center justify-content-lg-end">
                                        <input type="text" id="cep" placeholder="Busque pelo seu CEP" class="form-control" autocomplete="off">
                                        <button id="btn-buscar-cep" class="btn">
                                            <img src="<?= base_url('/static/images/search-icon.svg') ?>">Buscar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="alert-busca-cep" class="alert alert-danger w-100 text-center mx-auto"></div>

                <?php endif; ?>

                <div class="row">
                    <div class="col-12 px-3 mb-3 pb-2">
                        <div id="map"></div>
                    </div>
                </div>

                <?php if($tipo_pagina == 'vendedores' || $libera_infos): ?>

                    <div id="filtro" class="jumbotron py-2 mb-3">
                        <div class="row">
                            <div class="col-3">
                                <h3 class="m-0">Filtrar por</h3>
                            </div>
                            <div class="col-9 text-right">
                                <div class="row">
                                    <div class="input-group mb-2 mb-sm-0 col-md-6 col-lg-5 ml-auto">
                                        <select id="cidades" class="form-control">
                                            <option value="-1" estado="-1">Cidade</option>
                                        </select>
                                    </div>
                                    <div class="input-group col-md-4 col-lg-3">
                                        <select id="estados" class="form-control">
                                            <option value="-1">Estado</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if($tipo_pagina == 'assistencias'): ?>
                        <div class="row">

                            <div class="col-12 p-1 pb-0 mb-0">
                                <h2 class="col-12">Assistência e Manutenção Bombas ROWA do Brasil</h2>
                            </div>
            
                            <div class="col-12 p-1 pb-0 mb-3 px-4">
                                <?= textoSite(38) ?>
                            </div>
                            
                        </div>
                    <?php endif; ?>

                    <div class="row">

                        <div class="col-12 p-1 pb-0 mb-1">
                            <h2 class="col-12"><?= $tipo_pagina == 'assistencias' ? 'Assistências técnicas autorizadas' : 'Vendedores' ?></h2>
                        </div>
        
                        <?php if($tipo_pagina == 'vendedores'): ?>
                            <div class="col-12 p-1 pb-0 mb-1 px-4">
                                <?= textoSite($tipo_pagina == 'assistencias' ? 31 : 32) ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>

                    <?php
                        $i = 0;

                        foreach ($tipos as $nome => $tipo):
                    ?>
                        
                        <div class="row">

                            <div class="col-12">

                                <div class="row">

                                    <div class="entre-em-contato col-12 mx-4 entre-em-contato-<?= $nome=='Assistências' ? 'assistencia' : 'vendedor' ?>">
                                        <div>
                                            <?= textoSite($tipo_pagina == 'assistencias' ? 24 : 30) ?>
                                        </div>
                                    </div>

                                    <?php foreach ($tipo as $item):
                                        $infos = json_decode($item->arr_contatos, true);
                                    ?>
                                        <div class="col-lg-6 col-xl-4 mb-4 tipo-<?= $nome=='Assistências' ? 'assistencia' : 'vendedor' ?>">
                                            <div class="card card-representante" cidade="<?= $item->cid_nome.'-'.$item->cid_estado_uf ?>" estado="<?= $item->cid_estado_uf ?>">
                                                <div class="card-header"><?= $item->arr_nome ?></div>
                                                <div class="card-body py-2">
                                                    <div class="item-endereco" marker_id="<?= $i++ ?>" lat="<?= $item->arr_geo_latitude ?>" lng="<?= $item->arr_geo_longitude ?>">
                                                        <?= $item->cid_nome.'-'.$item->cid_estado_uf ?>
                                                    </div>
                                                </div>
                                                <div class="card-footer text-muted <?= $tipo_pagina == 'assistencias' ? 'text-center' : '' ?>">
                                                    <?php

                                                        if($tipo_pagina == 'assistencias'){

                                                            if($libera_infos){ ?>
                                                                <a href="#ver-contato" class="ver-contatos" arr_id="<?= $item->arr_id ?>">Ver contatos e endereço</a>
                                                            <?php } else { ?>
                                                                <?= textoSite(34) ?>
                                                            <?php }

                                                        } else {
            
                                                            foreach(['Telefone','Celular','WhatsApp','E-mail'] as $tipoContato){
                
                                                                if(isset($infos[$tipoContato])){
                
                                                                    foreach($infos[$tipoContato] as $contato){

                                                                        if($tipoContato == 'Telefone' or $tipoContato == 'Celular'){
                                                                            $link = 'tel:+55'.preg_replace('/([^0-9])+/','',$contato);
                                                                        } else if($tipoContato == 'WhatsApp'){
                                                                            $link = 'https://api.whatsapp.com/send?phone=55'.preg_replace('/([^0-9])+/','',$contato).'&text=Contato%20via%20site%20Bombas%20Rowa';
                                                                        } else if($tipoContato == 'E-mail'){
                                                                            $link = 'mailto:'.$contato.'?cc=sac@bombasrowa.com.br&subject=Contato%20via%20site%20Bombas%20Rowa';
                                                                        }

                                                                        ?>
                                                                            <div title="<?= $tipoContato ?>" class="item-<?= strtolower($tipoContato) ?>">
                                                                                <a href="<?= $link ?>" target="_blank"><?= $contato ?></a>
                                                                            </div>
                                                                        <?php
                                                                    }
                
                                                                }
                
                                                            }
                                                            
                                                        }
            
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                    
                                </div>
                                
                            </div>

                        </div>
                            
                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </div>

</main>

<!-- Modal contatos -->
<div class="modal fade" id="modal-contatos" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contatos da assistência</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="alert alert-danger ml-3 mr-3 mt-3 text-center" role="alert"></div>
            <div class="modal-body">

                <div class="modal-spinner">
                    <div class="d-flex justify-content-center pt-4 pb-4">
                        <div class="spinner-border text-danger" role="status">
                            <span class="sr-only">Carregando...</span>
                        </div>
                    </div>
                </div>

                <div class="modal-contatos-form">

                    <div class="modal-contatos-form-msg">Para visualizar os contatos de <span></span>, por favor preencha as informações abaixo.</div>

                    <input type="hidden" id="contatos-arr-id">
                
                    <div class="form-group">
                        <label for="contatos-nome">Seu nome</label>
                        <input type="text" class="form-control" id="contatos-nome" placeholder="Nome" maxlength="120">
                    </div>

                    <div class="form-group">
                        <label for="contatos-email">Seu e-mail</label>
                        <input type="email" class="form-control" id="contatos-email" placeholder="E-mail" maxlength="120">
                    </div>

                    <div class="form-group">
                        <label for="contatos-telefone">Seu telefone para contato</label>
                        <input type="tel" class="form-control" id="contatos-telefone" placeholder="Telefone" maxlength="120">
                    </div>

                    <div class="col-12 text-center mt-3 politica-de-privacidade">
                        <a href="<?= base_url('politica-de-privacidade') ?>" target="_blank">Política de privacidade e proteção de dados</a>
                    </div>

                </div>

                <div class="modal-contatos-infos">
                    <div class="nome"></div>
                    <div class="endereco item-endereco"></div>
                    <div class="cep"></div>
                    <div class="cidade"></div>
                    <div class="modal-contatos-infos-contatos-txt">Contatos</div>
                    <div class="contatos"></div>
                </div>

            </div>
            <div class="modal-footer">
                <button id="btn-solicita-contatos" type="button" class="btn btn-danger">Ver contatos</button>
            </div>
        </div>
    </div>
</div>
<!-- Fim modal contatos -->

<script>
    var rowaLocalizacoes = [
        <?php
            foreach ($tipos as $nome => $tipo):
                
                foreach ($tipo as $item):

                    $infoWindow =
                        '<div class="tip">'
                            .(($tipo_pagina == 'vendedores' || $libera_infos) ? '<div class="nome">'.$item->arr_nome.'</div>' : '')
                            .'<div class="tipo">'.$item->arr_tipo.'</div>'
                            .'<div class="cidade">'.$item->cid_nome.' - '.$item->cid_estado_uf.'</div>'
                            .($tipo_pagina == 'vendedores' ? '' :
                                ($libera_infos ?
                                    '<div class="contato">'.
                                        '<a href="#ver-contato" class="ver-contatos" arr_id="'.$item->arr_id.'">Ver contatos e endereço</a>'
                                    .'</div>'
                                    : textoSite(34)
                                )
                            )
                        .'</div>';

                ?>
                    
                    <?= '{' ?>
                        nome: '<?= (($tipo_pagina == 'vendedores' || $libera_infos) ? $item->arr_nome : 'Assistência').' - '.$item->cid_nome.' - '.$item->cid_estado_uf ?>',
                        rowa_id: '<?= $item->arr_id ?>',
                        tipo: '<?= $item->arr_tipo ?>',
                        infoWindow: '<?= $infoWindow ?>',
                        lat: <?= $item->arr_geo_latitude ?>,
                        lng: <?= $item->arr_geo_longitude ?>
                    <?= '},' ?>

                <?php endforeach;

            endforeach;
        ?>
    ];
</script>

<script defer src="https://maps.googleapis.com/maps/api/js?key=<?= GOOGLE_MAPS_API_KEY ?>&libraries=places&callback=initMap"></script>

<?php echo View('site/general/footer', ['js' => ['intlTelInput.min', 'jquery.mask.min','representantes']]); ?>