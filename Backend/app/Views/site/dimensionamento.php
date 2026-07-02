<?php echo View('site/general/header', ['title' => 'Meu Rowa - Dimensionamento', 'meta_title' => textoSite(42), 'css' => ['dimensionamento']]); ?>

<main>

    <div class="dimensionamento container my-3">

        <div class="row banner">
            <div class="col-12 text-center">
                <img src="static/images/banners-site/dimensionamento.jpg">
            </div>
        </div>

        <div class="row my-3 px-sm-2 mx-0">
            <div class="col-12 pl-0 pl-sm-3 pr-0">
                <h1>Dimensionamento</h1>

                <div class="pt-2 pb-2 pl-sm-5">

                    <h5 class="ml-0">Uso</h5>

                    <div class="row mb-3 mt-3 col-lg-7">
                        <div class="form-check mx-auto">
                            <input class="form-check-input" type="radio" name="uso" id="uso_residencial" value="residencial" checked>
                            <label class="form-check-label" for="uso_residencial">Uso residencial/casa</label>
                        </div>
                        <div class="form-check mx-auto">
                            <input class="form-check-input" type="radio" name="uso" id="uso_corporativo" value="corporativo">
                            <label class="form-check-label" for="uso_corporativo">Uso corporativo/empresa</label>
                        </div>
                    </div>

                    <hr>

                    <h5>Consumo</h5>
                    
                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_banheiro_lavabo" value="1" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Banheiro com lavatório (lavabo) - Vazão de 300 L/h</div>
                    </div>

                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_banheiro_chuveiro" value="0" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Banheiro (com chuveiro) - Vazão de 900 L/h</div>
                    </div>

                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_banheiro_ducha_panelao" value="0" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Banheiro com ducha panelão - Vazão de 2.000 L/h</div>
                    </div>

                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_torneira_cozinha" value="0" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Torneira de cozinha - Vazão de 300 L/h</div>
                    </div>

                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_maquina_lava_louca" value="0" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Máquina de Lavar Louça - Vazão de 300 L/h</div>
                    </div>

                    <div class="row pl-3 pl-sm-0 pl-md-5 pr-0 pb-2">
                        <input type="number" id="qtd_maquina_lavar_roupa" value="0" class="form-control" min=0 max="100" maxlength="3">
                        <div class="d-inline-block dimensionamento-descr">Máquina de Lavar Roupa - Vazão de 300 L/h</div>
                    </div>

                    <div id="alert-dim" class="alert alert-danger mt-3"></div>
                    
                    <div class="row">
                        <div class="col-12 mt-1 mb-3 text-center">
                            <button id="calcula-dimensionamento" class="btn btn-danger">
                                <div class="spinner-border spinner-border-sm mb-1 mr-2" role="status"></div>
                                <span></span>
                            </button>
                        </div>
                    </div>

                    <div id="resultado" class="jumbotron py-3 mb-3">
                        <h5 class="text-center">Resultado</h5>
                        <h6 class="text-center" id="vazao"></h6>

                        <div id="alert-dim-inside" class="alert mt-3"></div>

                        <div class="row mt-3 dim-result">
                            <div class="col-12 mb-3 mb-lg-0 col-lg-6 mx-auto">
                                <div class="card card-resultado text-center py-2">
                                    <div class="titulo"></div>
                                    <div class="produtos"></div>
                                </div>
                            </div>
                            
                            <div class="col-12 col-lg-6 mx-auto">
                                <div class="card card-resultado text-center py-2">
                                    <div class="titulo"></div>
                                    <div class="produtos"></div>
                                </div>
                            </div>

                            <div class="row observacoes">
                                <?= textoSite(20) ?>
                            </div>
                        </div>
                        
                        <div class="row mt-3 mb-2">
                            <div class="col-12 text-center">
                                <button id="rowa-contato" class="btn btn-success">Quero que a Rowa entre em contato comigo!</button>
                                <button id="rowa-envio-dim" class="btn btn-warning mt-3 mt-lg-0 ml-lg-3">Enviar dimensionamento para meu e-mail</button>
                            </div>
                        </div>

                        <div id="rowa-contato-form" class="row mt-4">
                            <div class="col-12">

                                <div>
                                    <h3 class="text-center">Solicitação de contato</h3>
                                </div>
                            
                                <div class="form-group">
                                    <label for="nome">Nome</label>
                                    <input type="text" id="nome" class="form-control" autocomplete="off">
                                </div>

                                <div class="row">
                                    <div class="form-group col-6">
                                        <label for="email" class="font-weight-bold">E-mail</label>
                                        <input type="email" id="email" required class="form-control" autocomplete="off">
                                    </div>
                                    <div class="form-group col-6">
                                        <label for="telefone">Telefone</label>
                                        <input type="text" id="telefone" class="form-control" autocomplete="off">
                                    </div>
                                </div>

                                <div id="alert-dim-contato" class="alert alert-danger"></div>
                                <div id="alert-dim-success" class="alert alert-success"></div>

                                <div class="row justify-content-center">
                                    <div class="col-12 text-center">
                                        <button id="rowa-contato-envia" class="btn btn-success">
                                            <div class="spinner-border spinner-border-sm mb-1 mr-2" role="status"></div>
                                            Solicitar contato
                                        </button>
                                    </div>
                                    <div class="politica-de-privacidade">
                                        <a href="<?= base_url('politica-de-privacidade') ?>" target="_blank">Política de Privacidade</a>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div id="rowa-envio-form" class="row mt-4">
                            <div class="col-12">

                                <div>
                                    <h3 class="text-center">Solicitação de envio</h3>
                                </div>
                            
                                <div class="row">
                                    <div class="form-group col-12">
                                        <label for="email" class="font-weight-bold">E-mail</label>
                                        <input type="email" id="email-envia" required class="form-control" autocomplete="off">
                                    </div>
                                </div>

                                <div id="alert-dim-contato-dim" class="alert alert-danger"></div>
                                <div id="alert-dim-success-dim" class="alert alert-success"></div>

                                <div class="row">
                                    <div class="col-12 text-center">
                                        <button id="rowa-dim-envia" class="btn btn-success">
                                            <div class="spinner-border spinner-border-sm mb-1 mr-2" role="status"></div>
                                            Enviar dimensionamento
                                        </button>
                                        <div class="politica-de-privacidade">
                                            <a href="<?= base_url('politica-de-privacidade') ?>" target="_blank">Política de Privacidade</a>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

</main>

<?php echo View('site/general/footer', ['js' => ['dimensionamento']]); ?>