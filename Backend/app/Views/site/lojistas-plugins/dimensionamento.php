<!DOCTYPE html>
<html lang="pt-BR" style="background-color: #212529;">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=yes">

    <?php if(ENVIRONMENT!=='development'): ?>
        <!-- Google Tag Manager -->
        <script>
            (function(w,d,s,l,i){
                w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-5L4FGXJL');
        </script>
        <!-- End Google Tag Manager -->
    <?php endif; ?>

    <link rel="stylesheet" href="<?= base_url('static/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('static/plugins/dimensionamento/css/style.css?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>">

    <title>Bombas Rowa</title>

</head>

<body style="background-color: #212529;">

    <?php if(ENVIRONMENT!=='development'): ?>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5L4FGXJL" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    <?php endif; ?>

    <div id="overlay">
        <div>
            <div class="overlay-logo"><img src="<?= base_url('static/plugins/dimensionamento/img/logos/logo-bombas-rowa-branco.svg') ?>"></div>
            <div class="overlay-msg"></div>
            <button id="overlay-btn-tentar-novamente" class="btn">Tentar novamente</button>
        </div>
    </div>

    <section id="other-overlays">

        <div id="overlay-nome">
            <div>
                <img id="btn-close-overlay-nome" src="<?= base_url('static/plugins/dimensionamento/img/icones/close.png') ?>">
                <div class="overlay-nome-logo"><img src="<?= base_url('static/plugins/dimensionamento/img/logos/logo-bombas-rowa-branco.svg') ?>"></div>
                <div class="overlay-nome-body">
                    <div>
                        <div class="form-group" tabindex='-1'>
                            <label for="input-nome">Seu nome</label>
                            <input id="input-nome" class="form-control" type="text" maxlength="75">
                        </div>
                        <div class="form-group">
                            <label for="input-email">Seu e-mail</label>
                            <input id="input-email" class="form-control" type="text" maxlength="75">
                        </div>
                        <button id="btn-entrar" class="btn">Entrar</button>
                        <button id="btn-entrar-sem-nome" class="btn">Entrar sem nome e e-mail</button>
                    </div>
                    <div id="info-politica-login">
                        <a href="https://www.bombasrowa.com.br/politica-de-privacidade/?utm_source=plugin-lojistas-dimensionamento" target="_blank">Política de privacidade</a>
                    </div>
                </div>
            </div>
        </div>

        <div id="modal" class="modal carousel-fade">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="modal-title text-center font-weight-bold"></div>
                    </div>
                    <div class="modal-body text-center"></div>
                    <div class="modal-alert">
                        <div class="alert alert-danger mx-2 text-center"></div>
                    </div>
                    <div class="modal-spinner">
                        <div class="spinner-border spinner-border-sm mb-1 mr-2"></div>
                        <div>Aguarde...</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">OK</button>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <header>
        <div id="logo">
            <img src="<?= base_url('static/plugins/dimensionamento/img/logos/logo-bombas-rowa-branco.svg') ?>">
        </div>
        <div id="go-back">
            <img src="<?= base_url('static/plugins/dimensionamento/img/icones/voltar.png') ?>">
        </div>
    </header>

    <main>

        <div id="home">

            <div id="saudacao">
                Olá,&nbsp;<span></span><img id="edit-name" src="<?= base_url('static/plugins/dimensionamento/img/icones/edit-black.png') ?>">
            </div>

            <div class="msg-bar">Escolha uma das opções abaixo</div>

            <div class="home-icon btn-dimensionamento btn-home-icon">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/dimensionamento-black.png') ?>">Dimensionamento
            </div>

            <div class="home-icon btn-produtos btn-home-icon">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/produtos-black.png') ?>">Produtos
            </div>

            <div class="home-icon btn-contato btn-home-icon">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/contato-black.png') ?>">Contato
            </div>

            <a href="https://www.bombasrowa.com.br/catalogo-online/?utm_source=plugin-lojistas-dimensionamento" class="home-icon btn-catalogo btn-home-hidden" target="_blank">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/catalogo-black.png') ?>">Catálogo online
            </a>

            <a href="https://www.bombasrowa.com.br/?utm_source=plugin-lojistas-dimensionamento" class="home-icon btn-site btn-home-hidden" target="_blank">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/site-black.png') ?>">Visite nosso site
            </a>

            <div id="info-politica">
                <a href="https://www.bombasrowa.com.br/politica-de-privacidade/?utm_source=plugin-lojistas-dimensionamento" target="_blank">Política de privacidade</a>
            </div>

        </div>

        <div id="produtos">
            <div class="title"></div>
            <div id="produtos-body" class="item-body"></div>
        </div>

        <div id="dimensionamento">
            <div class="title">Dimensionamento</div>
            <div id="dimensionamento-body" class="item-body">

                <div id="db-version" class="text-center d-none">
                    <span></span> - <a id="link-update-db" href="#atualizar">atualizar</a>
                </div>

                <hr>

                <div class="dim-uso">
                    <h4>Uso</h4>
                    <div>
                        <input name="uso" type="radio" id="uso-residencial" checked>
                        <label for="uso-residencial">Uso residencial/casa</label>
                    </div>
                    <div>
                        <input name="uso" type="radio" id="uso-corporativo">
                        <label for="uso-corporativo">Uso corporativo/empresa</label>
                    </div>
                </div>

                <hr>

                <div class="dim-itens-geral">
                    <div class="dim-itens">
                        <h4>Consumo</h4>
                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_banheiro_lavabo" value="1" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Banheiro com lavatório (lavabo)<br><span>Vazão de 300 L/h</span></div>
                        </div>

                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_banheiro_chuveiro" value="0" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Banheiro (com chuveiro)<br><span>Vazão de 900 L/h</span></div>
                        </div>

                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_banheiro_ducha_panelao" value="0" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Banheiro com ducha panelão<br><span>Vazão de 2.000 L/h</span></div>
                        </div>

                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_torneira_cozinha" value="0" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Torneira de cozinha<br><span>Vazão de 300 L/h</span></div>
                        </div>

                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_maquina_lava_louca" value="0" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Máquina de Lavar Louça<br><span>Vazão de 300 L/h</span></div>
                        </div>

                        <div class="dim-linha">
                            <input type="tel" pattern="[0-9]*" id="qtd_maquina_lavar_roupa" value="0" class="form-control" min=0 max="100" maxlength="3">
                            <div class="dim-descr">Máquina de Lavar Roupa<br><span>Vazão de 300 L/h</span></div>
                        </div>
                        <div id="alert-dim" class="alert alert-danger mt-3"></div>
                        <div>
                            <button id="btn-dim-calcular" class="btn">Calcular</button>
                        </div>
                    </div>
                </div>

                <div id="dim-resultado">
                    <div class="dim-res-titulo">Resultado</div>
                    <div class="dim-res-msg">Os produtos que mais atendem à vazão total fornecida são:</div>
                    <div class="dim-res-msg-superior"></div>
                    <div class="dim-result">
                        <div class="card card-resultado text-center py-2 pressao-media">
                            <div class="titulo">Pressão Média</div>
                            <div class="produtos"></div>
                        </div>
                        <div class="card card-resultado text-center py-2 pressao-alta">
                            <div class="titulo">Pressão Alta</div>
                            <div class="produtos"></div>
                        </div>
                        <div class="card card-resultado text-center py-2 pressao-muito-alta">
                            <div class="titulo">Pressão Muito Alta</div>
                            <div class="produtos"></div>
                        </div>
                    </div>
                    <div class="dim-result-obs">
                        <ul>
                            <li>Para tubulações antigas recomendamos a linha SFL.</li>
                            <li>Para a linha a SFL todos os pontos de consumo devem estar 35 cm abaixo da caixa de água.</li>
                            <li>Caso a válvula de descarga esteja interligada com a tubulação pressurizada, utilize um equipamento Max Press 30E com tanque de 24L ou superior, mantendo assim o conforto.</li>
                            <li>Para sistemas de aquecimento com aquecedor de passagem a Gás, é recomendável os equipamentos da linha SFL.</li>
                            <li>Para sistemas solares de alta pressão, recomendamos os equipamentos da linha Press.</li>
                        </ul>
                    </div>
                    <div class="dim-result-btns d-none">
                        <!-- <button id="rowa-contato-dim" class="btn btn-success">Quero que a Rowa entre em contato comigo!</button> -->
                        <a href="https://api.whatsapp.com/send?phone=5511&text=Contato%20dimensionamento%20Rowa" target="_blank" class="btn btn-success">Quero entrar em contato</a>
                        <button id="rowa-envio-dim" class="btn btn-warning mt-3">Enviar dimensionamento para meu e-mail</button>
                    </div>
                </div>

            </div>
        </div>

    </main>

    <nav class="d-none">
        <div>
            <button class="btn btn-home d-none">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/home.png') ?>">
                <div>Home</div>
            </button>
            <button class="btn btn-dimensionamento">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/dimensionamento.png') ?>">
                <div>Dimensionamento</div>
            </button>
            <button class="btn btn-produtos d-none">
                <img src="<?= base_url('static/plugins/dimensionamento/img/icones/produtos.png') ?>">
                <div>Produtos</div>
            </button>
        </div>
    </nav>

    <script src="<?= base_url('static/js/jquery-3.5.1.min.js') ?>"></script>
    <script src="<?= base_url('static/js/bootstrap.min.js') ?>"></script>

    <script src="<?= base_url('static/plugins/dimensionamento/js/utils.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/areas/home.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/areas/produtos.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/areas/dimensionamento.js?v=1.3'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/areas/contato.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/ui.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>
    <script src="<?= base_url('static/plugins/dimensionamento/js/load.js?v=1.2'.ENVIRONMENT_CACHE_HELPER) ?>"></script>

    <?php echo View('site/general/analytics'); ?>

</body>

</html>