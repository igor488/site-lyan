(function(){
    return {

        init: function(){

            $('button.btn-aberto').on('click', function(){

                let $divVideo = $('div.treinamentos #video'),
                    $video = $('<iframe frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>'),
                    videoURL = $(this).attr('video-url') + '?autoplay=1';
                
                $divVideo.html('');
                $video.attr('src', videoURL);
                $divVideo.append($video);
                $divVideo.slideDown(450);

                $('html').animate({
                    scrollTop: $divVideo.offset().top - 100
                }, 1250);
                
            });

            $('button.btn-inscricao').on('click', function(){

                let $divForm = $('div#rowa-inscricao-form'),
                    treinamentoId = $(this).attr('treinamento-id'),
                    treinamentoTipo = $(this).attr('treinamento-tipo'),
                    treinamentoTitulo = $(this).parents('.card').find('.card-header span').html(),
                    treinamentoData = $(this).parents('.card').find('.card-body .data span').html();
                
                $divForm.find('h5').html(treinamentoTitulo + ' - Data: ' + treinamentoData);
                $divForm.find('input#treinamento-id').val(treinamentoId);
                $divForm.find('span.nome-tipo-treinamento').text(treinamentoTipo);

                $divForm.slideDown(350);

                $('html').animate({
                    scrollTop: $divForm.offset().top - 50
                }, 1250);

                $divForm.find('input[type="text"]').eq(0).focus();

                $('div.alert').hide();

            });

            $('button#rowa-inscricao-envia').on('click', function(){
                let $divForm = $('div#rowa-inscricao-form');
    
                let dados = {
                    nome: $divForm.find('input#nome').val().trim(),
                    rg: $divForm.find('input#rg').val()?.trim() || '',
                    email: $divForm.find('input#email').val().trim(),
                    telefone: $divForm.find('input#telefone').val().trim(),
                    empresa: $divForm.find('input#empresa').val().trim(),
                    cnpj: $divForm.find('input#cnpj').val()?.trim() || '',
                    treinamento_id: $divForm.find('input#treinamento-id').val().trim()
                };

                if(dados.nome.length === 0){
                    $divForm.find('input#nome').focus();
                    return;
                }
    
                if(dados.email.length === 0 || !(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email))){
                    $divForm.find('input#email').focus();
                    return;
                }

                if(dados.telefone.length === 0){
                    $divForm.find('input#telefone').focus();
                    return;
                }
    
                let $btn = $(this);
                let $alert = $('div#alert-inscricao-erro');
                let $alertSucesso = $('div#alert-inscricao-success');
    
                $.ajax({
                    url: BASE_URL + '/treinamentos/inscricao',
                    type: 'POST',
                    dataType: 'json',
                    data: dados,
                    beforeSend: () => {
                        $btn.find('div.spinner-border').css({'display': 'inline-block'});
                        $btn.attr('disabled','');
                        $alert.hide();
                        $alertSucesso.hide();
                    },
                    error: (jqXHR, textStatus, errorThrown) => {
                        $alert.html('Erro ao realizar a solicitação ao servidor. Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                    },
                    success: (data, textStatus, jqXHR) => {
                        if(data.status == 1){
                            $divForm.find('input[type="text"], input[type="email"]').val('');
                            $alertSucesso.html(data.msg).show();
                        } else {
                            $alert.html(data.msg).show();
                        }
                    },
                    complete: () => {
                        $btn.find('div.spinner-border').hide();
                        $btn.removeAttr('disabled');
                    }
                });
            });

            //Seleciona o treinamento
            let regexS = /\?id=([0-9]+)/,
                regex = new RegExp(regexS),
                id = regex.exec(location.href);

            if(id != null){
                let $tre = $('#tre_id_' + id[1]);

                $tre.addClass('destaque-treinamento');

                $('html').animate({
                    scrollTop: $tre.offset().top - 100
                }, 1250);
            }

            //Seleciona o tipo de treinamento treinamento
            let regexTipo = /\?tipo=([A-Z\-]+)/i,
                regexT = new RegExp(regexTipo),
                tipo = regexT.exec(location.href);

            if(tipo != null){

                if(tipo[1] == 'online'){
                    $tipoTre = $('h2').eq(0);
                } else if(tipo[1] == 'abertos-ao-publico'){
                    $tipoTre = $('h2').eq(1);
                } else {
                    $tipoTre = $('h2').eq(2);
                }

                $('html').animate({
                    scrollTop: $tipoTre.offset().top - 100
                }, 1250);
            }
                
        }
        
    }
})().init();