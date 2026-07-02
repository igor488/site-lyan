function openDimensionamento(addHist = true, clearResult = true){
    $('main > div').css({'display': 'none'});

    if(clearResult){
        $('#dimensionamento #dim-resultado').css({'display': 'none'});
        $('#dimensionamento #dim-resultado .card-resultado .produtos').html('');
        $('#dim-resultado').attr('data', '');
        
        $('#dimensionamento-body .dim-itens input[type="tel"]').val(0);
        $('#dimensionamento-body input#qtd_banheiro_lavabo').val(1);
        //$('#dimensionamento-body').css({'margin-bottom': '50%'});

        setTimeout(() => {
            let first_input = $('#dimensionamento-body input[type="tel"]:first');
            setFocusEnd(first_input[0]);
        }, 50);
    }
    
    $('#dimensionamento').css({'display': 'flex'});
    //window.scrollTo(0, 0);

    if(addHist){
        addHistory('openDimensionamento');
    }

    $('header #go-back').css({'display': 'none'});
}

async function calcDimensionamento(){

    $('#dimensionamento #dim-resultado .card-resultado .produtos').html('');
    $('#dim-resultado').attr('data', '');

    $('#alert-dim').css({'display': 'none'});
    $('#dim-resultado').css({'display': 'none'});
    
    let qtd_banheiro_lavabo = $('input#qtd_banheiro_lavabo').val();
    let qtd_banheiro_chuveiro = $('input#qtd_banheiro_chuveiro').val();
    let qtd_banheiro_ducha_panelao = $('input#qtd_banheiro_ducha_panelao').val();
    let qtd_torneira_cozinha = $('input#qtd_torneira_cozinha').val();
    let qtd_maquina_lava_louca = $('input#qtd_maquina_lava_louca').val();
    let qtd_maquina_lavar_roupa = $('input#qtd_maquina_lavar_roupa').val();

    let vazaoTotal = parseInt(qtd_banheiro_lavabo) * 300 +
              parseInt(qtd_banheiro_chuveiro) * 900 +
              parseInt(qtd_banheiro_ducha_panelao) * 2000 +
              parseInt(qtd_torneira_cozinha) * 300 +
              parseInt(qtd_maquina_lava_louca) * 300 +
              parseInt(qtd_maquina_lavar_roupa) * 300;

    if(vazaoTotal <= 0){
        alertDimensionamento('Selecione pelo menos 1 item de consumo!');
        return;
    }

    let vazaoTotalInicial = vazaoTotal;

    if($('#uso-residencial').is(':checked')){
        vazaoTotal *= 0.5;
    } else if($('#uso-corporativo').is(':checked')){
        vazaoTotal *= 0.7;
    } else {
        alertDimensionamento('O tipo uso fornecido não é aceito!');
        return;
    }

    let resultJson = {};

    $('#dimensionamento-body #dim-resultado .dim-res-msg').hide();
    $('#dimensionamento-body #dim-resultado .dim-res-msg-superior').hide();

    if(vazaoTotal > 20000){

        //Vazão superior a 20.000 L/h
        let contatos = await getCachedType('contatos');
        let msg = contatos.dim_vazao_superior;

        resultJson = {
            status: 2,
            vazaoTotal: vazaoTotalInicial + 'L/h | ' + vazaoTotal + ' L/h',
            vazaoInicial: vazaoTotalInicial + 'L/h',
            quantidades: {
                banheiro_lavabo: qtd_banheiro_lavabo,
                banheiro_chuveiro: qtd_banheiro_chuveiro,
                banheiro_ducha_panelao: qtd_banheiro_ducha_panelao,
                torneira_cozinha: qtd_torneira_cozinha,
                maquina_lava_louca: qtd_maquina_lava_louca,
                maquina_lavar_roupa: qtd_maquina_lavar_roupa
            },
            msg: msg,
            origem: 'Plugin lojista Rowa ' + appVersion + ' - Produtos DB versão ' + getProdutosVersion()
        };

        $('#dimensionamento-body #dim-resultado .dim-res-msg-superior').html(msg).show();

        $('#dimensionamento-body #dim-resultado .card-resultado').css({'display': 'none'});

    } else {

        let produtosPressoes = await getPressoesDimensionamento();
        let imagens = (await getCachedType('imagens'))['produtos'];

        let resultPressaoMedia = [];
        let resultPressaoAlta = [];
        let resultPressaoMuitoAlta = [];

        let jsonResultPressaoMedia = [];
        let jsonResultPressaoAlta = [];
        let jsonResultPressaoMuitoAlta = [];

        for(const produto of produtosPressoes){
            let pressoes = produto.pro_pressoes_dimensionamento;

            if(pressoes.pressao_media.min <= vazaoTotal && pressoes.pressao_media.max > vazaoTotal){
                resultPressaoMedia.push(produto);
            }

            if(pressoes.pressao_alta.min <= vazaoTotal && pressoes.pressao_alta.max > vazaoTotal){
                resultPressaoAlta.push(produto);
            }

            if(pressoes.pressao_muito_alta.min <= vazaoTotal && pressoes.pressao_muito_alta.max > vazaoTotal){
                resultPressaoMuitoAlta.push(produto);
            }
        }

        [
            {div: 'pressao-media', produtos: resultPressaoMedia, jsonResult: jsonResultPressaoMedia},
            {div: 'pressao-alta', produtos: resultPressaoAlta, jsonResult: jsonResultPressaoAlta},
            {div: 'pressao-muito-alta', produtos: resultPressaoMuitoAlta, jsonResult: jsonResultPressaoMuitoAlta}
        ].forEach((unit) => {
            let divResult = $('#dimensionamento-body #dim-resultado .dim-result .' + unit.div + ' .produtos');
            divResult.html('');

            if(unit.produtos.length > 0){
                divResult.parents('.card-resultado').css({'display': 'block'});
            } else {
                divResult.parents('.card-resultado').css({'display': 'none'});
                return;
            }

            for(const produto of unit.produtos){
                let imgBase64 = imagens[produto.pro_imagem];
                divResult.append(
                        '<div class="dim-res-produto" pro_id="' + produto.pro_id + '">'
                            + '<div class="dim-prod-img"><img src="data:image/png;base64,' + imgBase64 + '"></div>'
                            + produto.pro_nome
                        + '</div>'
                    );
                unit.jsonResult.push({ produto: produto.pro_nome, link: produto.link_site  });
            }
        });

        resultJson = {
            status: 1,
            vazaoTotal: vazaoTotalInicial + 'L/h | ' + vazaoTotal + ' L/h',
            vazaoInicial: vazaoTotalInicial + 'L/h',
            totalProdutos: resultPressaoMedia.length + resultPressaoAlta.length + resultPressaoMuitoAlta.length,
            quantidades: {
                banheiro_lavabo: qtd_banheiro_lavabo,
                banheiro_chuveiro: qtd_banheiro_chuveiro,
                banheiro_ducha_panelao: qtd_banheiro_ducha_panelao,
                torneira_cozinha: qtd_torneira_cozinha,
                maquina_lava_louca: qtd_maquina_lava_louca,
                maquina_lavar_roupa: qtd_maquina_lavar_roupa
            },
            resultado: {
                pressaoMedia: {
                    titulo: 'Pressão Média',
                    produtos: jsonResultPressaoMedia
                },
                pressaoAlta: {
                    titulo: 'Pressão Alta',
                    produtos: jsonResultPressaoAlta
                },
                pressaoMuitoAlta: {
                    titulo: 'Pressão Muito Alta',
                    produtos: jsonResultPressaoMuitoAlta
                }
            },
            origem: 'Plugin lojista Rowa ' + appVersion + ' - Produtos DB versão ' + getProdutosVersion()
        };

        $('#dimensionamento-body #dim-resultado .dim-res-msg').show();
        
    }

    $('#dim-resultado').attr('data', JSON.stringify(resultJson));
    //$('#dimensionamento-body').css({'margin-bottom': '0'});

    $('#dim-resultado').css({'display': 'block'});
    $('html').animate({ scrollTop: $('#dimensionamento #dim-resultado').offset().top - 85 }, 650, 'swing');

}

function alertDimensionamento(msg){
    $('#alert-dim').text(msg).show();
}

async function getPressoesDimensionamento(){
    let jsonProdutos = await getCachedType('produtos');
    let listDimensionamento = [];

    for(const grupo of jsonProdutos.linhas_grupos){
        for(const linha of grupo.linhas){
            for(const produto of linha.produtos){
                if(produto.pro_pressoes_dimensionamento){
                    listDimensionamento.push(produto);
                }
            }
        }
    };

    return listDimensionamento;
}

function sendDimContato(){

    let $modal = $('#modal');

    let dados = {
        nome: $modal.find('input#dim-nome').val().trim(),
        email: $modal.find('input#dim-email').val().trim(),
        telefone: $modal.find('input#dim-telefone').val().trim(),
        info: $('div#dim-resultado').attr('data')
    };

    if (dados.email.length === 0 || !(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email))) {
        $modal.find('input#dim-email').focus();
        return;
    }

    let $alert = $('#modal .modal-alert');

    $.ajax({
        url: base_url + '/dimensionamento/solicita-contato',
        type: 'POST',
        dataType: 'json',
        data: dados,
        beforeSend: () => {
            $('#modal .modal-spinner').css({'display': 'flex'});
            $('#modal .modal-body').hide();
            $alert.hide();
        },
        error: (jqXHR, textStatus, errorThrown) => {
            $alert.find('.alert').html('Erro ao enviar solicitação.<br>Verifique sua conexão com a internet e tente novamente.');
            $alert.css({'display': 'flex'});
        },
        success: (data, textStatus, jqXHR) => {
            if (data.status == 1) {
                showModal('Solicitação enviada', data.msg, true);
            } else {
                $alert.find('.alert').html(data.msg);
                $alert.css({'display': 'flex'});
            }
        },
        complete: () => {
            $('#modal .modal-spinner').hide();
            $('#modal .modal-body').show();
        }
    });

}

function sendDimensionamento(){
    
    let $modal = $('#modal');

    let dados = {
        email: $modal.find('input#dim-email').val().trim(),
        info: $('div#dim-resultado').attr('data')
    };

    if (dados.email.length === 0 || !(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email))) {
        $modal.find('input#dim-email').focus();
        return;
    }

    let $alert = $('#modal .modal-alert');

    $.ajax({
        url: base_url + '/dimensionamento/solicita-envio',
        type: 'POST',
        dataType: 'json',
        data: dados,
        beforeSend: () => {
            $('#modal .modal-spinner').css({'display': 'flex'});
            $('#modal .modal-body').hide();
            $alert.hide();
        },
        error: (jqXHR, textStatus, errorThrown) => {
            $alert.find('.alert').html('Erro ao enviar solicitação.<br>Verifique sua conexão com a internet e tente novamente.');
            $alert.css({'display': 'flex'});
        },
        success: (data, textStatus, jqXHR) => {
            if (data.status == 1) {
                showModal('Dimensionamento enviado', data.msg, true);
            } else {
                $alert.find('.alert').html(data.msg);
                $alert.css({'display': 'flex'});
            }
        },
        complete: () => {
            $('#modal .modal-spinner').hide();
            $('#modal .modal-body').show();
        }
    });

}