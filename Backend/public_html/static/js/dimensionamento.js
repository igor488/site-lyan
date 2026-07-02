jQuery.fn.onlyNumbers = function() {
    return this.each(function() {
        $(this).keydown(function(e) {
            var key = e.charCode || e.keyCode || 0;
            // allow backspace, tab, delete, arrows, numbers and keypad numbers ONLY
            // home, end, period, and numpad decimal
            return (
                key == 8 ||
                key == 9 ||
                key == 46 ||
                key == 110 ||
                key == 190 ||
                (key >= 35 && key <= 40) ||
                (key >= 48 && key <= 57) ||
                (key >= 96 && key <= 105));
        });
    });
};

(function() {
    return {

        init: function() {
            let $btn = $('div.dimensionamento button#calcula-dimensionamento');

            $('input[type="number"]').onlyNumbers();

            $('input[type="number"]').on('blur', function() {
                let val = $(this).val();
                if (val.length > 3) {
                    $(this).val('100');
                    return;
                }

                if (parseInt(val) > 100) {
                    $(this).val('100');
                }
            });

            $btn.on('click', this.calculaDimensionamento);
            $btn.find('span').html('Calcular');

            $('div.spinner-border').hide();

            $('button#rowa-contato').on('click', function() {
                $('div#rowa-contato-form').slideDown();
                $('div#rowa-envio-form').slideUp();
                //$(this).parents('div.row').eq(0).slideUp();
                $('div#resultado input').val('');
                $('.alert').hide();
                $('input#nome').focus();
            });

            $('button#rowa-envio-dim').on('click', function() {
                $('div#rowa-envio-form').slideDown();
                $('div#rowa-contato-form').slideUp();
                //$(this).parents('div.row').eq(0).slideUp();
                $('div#resultado input').val('');
                $('.alert').hide();
                $('input#email-envia').focus();
            });

            $('button#rowa-contato-envia').on('click', this.solicitaContato);
            $('button#rowa-dim-envia').on('click', this.solicitaEnvio);
        },

        calculaDimensionamento: function(event) {

            event.preventDefault();

            let $div = $('div.dimensionamento');

            let campos = [
                'qtd_banheiro_lavabo',
                'qtd_banheiro_chuveiro',
                'qtd_banheiro_ducha_panelao',
                'qtd_torneira_cozinha',
                'qtd_maquina_lava_louca',
                'qtd_maquina_lavar_roupa',
            ];

            let dados = {
                uso: $div.find('input[name="uso"]:checked').val()
            };

            let total = 0;

            let erroValor = false;

            campos.forEach(campo => {
                let $campo = $div.find('input#' + campo),
                    valor = $campo.val();

                if (valor < 0 || valor > 100 || valor === 'undefined') {
                    erroValor = $campo;
                    return;
                }

                if (valor.trim() === '') {
                    $campo.val('0');
                    valor = 0;
                }

                valor = parseInt(valor);

                dados[campo] = valor;
                total += valor;
            });

            let $btn = $('div.dimensionamento button#calcula-dimensionamento'),
                $alert = $('div.dimensionamento div#alert-dim'),
                $alertInside = $('div.dimensionamento div#alert-dim-inside'),
                $resultado = $('div.dimensionamento div#resultado'),
                $resultadoDimResult = $('div.dimensionamento div#resultado div.dim-result');

            if (erroValor) {
                $alert.html('O valor deve ser de no máximo 100!').show();
                erroValor.focus();
                return;
            }

            if (total == 0) {
                $alert.html('Selecione pelo menos 1 item de consumo!').show();
                return;
            }

            $.ajax({
                url: BASE_URL + '/dimensionamento/calculo',
                type: 'POST',
                dataType: 'json',
                data: dados,
                beforeSend: () => {
                    $btn.find('span').html('Calculando...');
                    $btn.find('div.spinner-border').show();
                    $btn.attr('disabled', '');
                    $alert.html('').hide();
                    $alertInside.html('').hide();
                    $resultado.hide();
                    $resultado.find('h6#vazao').html('');
                    $resultado.find('.titulo').html('');
                    $resultado.find('.produtos').html('');
                    $resultadoDimResult.hide();
                },
                error: (jqXHR, textStatus, errorThrown) => {
                    $alert.html('Erro ao realizar a solicitação ao servidor. Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                },
                success: (data, textStatus, jqXHR) => {
                    if (data.status == 1 || data.status == 2) {

                        let $cards = $resultado.find('.card');

                        let res = data.resultado;

                        $resultado.attr('data', JSON.stringify(data));

                        if (data.status == 2) {

                            $alertInside.html(data.msg).show(0);

                        } else if (data.totalProdutos == 0) {

                            $resultado.find('h6#vazao').html('<br><strong>Nenhum produto encontrado para a vazão total fornecida!</strong><br><br>Por favor, entre em contato com o departamento comercial.');

                        } else {
                            $resultado.find('h6#vazao').html('Os produtos que mais atendem à vazão total fornecida são:');

                            $resultadoDimResult.show(0);

                            //['pressaoMedia','pressaoAlta','pressaoMuitoAlta'].forEach(function(value, index){
                            ['pressaoAlta', 'pressaoMuitoAlta'].forEach(function(value, index) {
                                //Título
                                $cards.eq(index).find('.titulo').html(res[value].titulo);

                                let $divProdutps = $cards.eq(index).find('.produtos');

                                if (res[value].produtos.length == 0) {
                                    $divProdutps.append($('<div class="no-products">').html('[Nenhum produto encontrado]'));
                                } else {
                                    //Produtos
                                    res[value].produtos.forEach((element) => {
                                        let $link = $('<a target="_blank">').attr('href', element.link).html(element.produto);
                                        $divProdutps.append($link);
                                        $divProdutps.append($('<br>'));
                                    });
                                }

                            });
                        }

                        $resultado.show();

                    } else {
                        $alert.html(data.msg).show();
                    }
                },
                complete: () => {
                    $btn.find('span').html('Calcular');
                    $btn.find('div.spinner-border').hide();
                    $btn.removeAttr('disabled');
                }
            });

        },

        solicitaContato: function() {
            let $divContato = $('div#rowa-contato-form');

            let dados = {
                nome: $divContato.find('input#nome').val().trim(),
                email: $divContato.find('input#email').val().trim(),
                telefone: $divContato.find('input#telefone').val().trim(),
                info: $('div#resultado').attr('data')
            };

            if (dados.email.length === 0 || !(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email))) {
                $divContato.find('input#email').focus();
                return;
            }

            let $btn = $('div.dimensionamento button#rowa-contato-envia');
            let $alert = $('div.dimensionamento div#alert-dim-contato');
            let $alertSucesso = $('div.dimensionamento div#alert-dim-success');

            $.ajax({
                url: BASE_URL + '/dimensionamento/solicita-contato',
                type: 'POST',
                dataType: 'json',
                data: dados,
                beforeSend: () => {
                    $btn.find('div.spinner-border').show();
                    $btn.attr('disabled', '');
                    $alert.hide();
                    $alertSucesso.hide();
                },
                error: (jqXHR, textStatus, errorThrown) => {
                    $alert.html('Erro ao realizar a solicitação ao servidor. Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                },
                success: (data, textStatus, jqXHR) => {
                    if (data.status == 1) {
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

        },

        solicitaEnvio: function() {
            let dados = {
                email: $('div#rowa-envio-form').find('input#email-envia').val().trim(),
                info: $('div#resultado').attr('data')
            };

            if (dados.email.length === 0 || !(/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(dados.email))) {
                $('div#rowa-envio-form input#email-envia').focus();
                return;
            }

            let $btn = $('div.dimensionamento button#rowa-dim-envia');
            let $alert = $('div.dimensionamento div#alert-dim-contato-dim');
            let $alertSucesso = $('div.dimensionamento div#alert-dim-success-dim');

            $.ajax({
                url: BASE_URL + '/dimensionamento/solicita-envio',
                type: 'POST',
                dataType: 'json',
                data: dados,
                beforeSend: () => {
                    $btn.find('div.spinner-border').show();
                    $btn.attr('disabled', '');
                    $alert.hide();
                    $alertSucesso.hide();
                },
                error: (jqXHR, textStatus, errorThrown) => {
                    $alert.html('Erro ao realizar a solicitação ao servidor. Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                },
                success: (data, textStatus, jqXHR) => {
                    if (data.status == 1) {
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
        }
    }

})().init();