let map;

const markers = [];
const infoWindows = [];

function initMap() {

    map = new google.maps.Map(document.getElementById("map"), {
        center: {
            lat: -21.5,
            lng: -55.0
        },
        zoom: 4.3,
    });

    const image = {
        url: BASE_URL + '/static/images/icons/marker.png',
        size: new google.maps.Size(28, 34),
        origin: new google.maps.Point(0, 0),
        anchor: new google.maps.Point(14, 17),
    };

    rowaLocalizacoes.forEach((item) => {
        const marker = new google.maps.Marker({
            position: {
                lat: item.lat,
                lng: item.lng
            },
            map,
            icon: image,
            title: item.nome
        });

        const infoWindow = new google.maps.InfoWindow({
            content: item.infoWindow
        });

        marker.rowa_id = item.rowa_id;

        marker.addListener('click', () => {
            infoWindow.open(map, marker);
        });

        markers.push(marker);
        infoWindows.push(infoWindow);
    });

    initBuscaCEP();

}

function initBuscaCEP() {

    const $inputCEP = $('input#cep');
    const $btnBuscaCEP = $('button#btn-buscar-cep');
    
    if($inputCEP.length == 0){
        return;
    }
  
    const inputCepElement = $inputCEP[0];

    $inputCEP.mask('00000-000');

    $inputCEP.on('keydown', function(event){
        if(event.keyCode==13){
            event.preventDefault();
            event.stopPropagation();
            //this.style.color = '#fff';
        }
    });

    const autocomplete = new google.maps.places.Autocomplete(inputCepElement, {
        componentRestrictions: { country: 'br' },
        fields: ['address_components', 'geometry.location'],
        types: ['postal_code'],
    });

    autocomplete.addListener('place_changed', function(){

        const place = autocomplete.getPlace();

        if(typeof(place.name) != 'undefined'){
            inputCepElement.value = '';
            return;
        }

        let latitude = null, longitude = null;
        let cep = '';

        Object.keys(place).forEach(key => {
            const obj = place[key];

            if(key == 'address_components'){
                obj.forEach(key2 => {
                    if(
                        key2.types && key2.long_name && key2.types[0] &&
                        (key2.types[0] == 'postal_code' || key2.types[0] == 'postal_code_prefix')
                    ){
                        cep = key2.long_name;
                    }
                });
            } else if(key == 'geometry'){
                if(obj.location && obj.location.lat && obj.location.lng){
                    latitude = obj.location.lat();
                    longitude = obj.location.lng();
                }
            }

        });

        $inputCEP.attr('latitude', latitude);
        $inputCEP.attr('longitude', longitude);

        $inputCEP.attr('cep', cep);

        inputCepElement.value = cep;

        enviaConsultaLatLong();
       
    });

    $btnBuscaCEP.on('click', function(event){
        event.preventDefault();
        enviaConsultaLatLong();
    });

}

function enviaConsultaLatLong(){

    const $inputCEP = $('input#cep');
    const $btnBuscaCEP = $('button#btn-buscar-cep');

    const cep = $inputCEP.attr('cep');
    const latitude = $inputCEP.attr('latitude');
    const longitude = $inputCEP.attr('longitude');

    if(!!!cep || !!!latitude || !!!longitude){
        $inputCEP.val('');
        focusEnd($inputCEP[0]);
        return;
    }

    const $alert = $('#alert-busca-cep');

    $.ajax({
        url: BASE_URL + '/assistencias/buscar',
        type: 'POST',
        dataType: 'json',
        data: {
            cep: cep,
            latitude: latitude,
            longitude: longitude
        },
        beforeSend: () => {
            $inputCEP.prop('disabled', true);
            $btnBuscaCEP.prop('disabled', true);
            $alert.slideUp(120);
        },
        error: (jqXHR, textStatus, errorThrown) => {
            $alert.html('Erro ao realizar a solicitação ao servidor.<br>Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).slideDown(120);
        },
        success: (data, textStatus, jqXHR) => {
            if(data.status) {

                const marker = markers.filter(marker => {
                    return marker.rowa_id == data.result.assistencia.id;
                })[0];

                map.setZoom(17);
                map.setCenter({
                    lat: parseFloat(data.result.assistencia.latitude),
                    lng: parseFloat(data.result.assistencia.longitude)
                });

                for(let i=0;i<infoWindows.length;i++){
                    infoWindows[i].close();
                }
                
                new google.maps.event.trigger(marker, 'click');

                $('html').animate({
                    scrollTop: $("#map").offset().top - 100
                }, 1250);

            } else {
                $alert.html(data.msg).slideDown(120);
            }
        },
        complete: () => {
            $inputCEP.prop('disabled', false);
            $btnBuscaCEP.prop('disabled', false);

            $inputCEP.removeAttr('latitude');
            $inputCEP.removeAttr('longitude');
            $inputCEP.removeAttr('cep');
            $inputCEP.val('');
        }
    });

}

(function(){
    return {
        init: function(){

            let _this = this;

            let $cards = $('div.card-representante');

            let $selectCidades = $('select#cidades'),
                $selectEstados = $('select#estados');

            let cidades = [],
                estados = [];

            $cards.each(function(){
                let cidade = $(this).attr('cidade'),
                    estado = $(this).attr('estado');

                if(cidades.map((item) => item.cidade).indexOf(cidade) == -1){
                    cidades.push({
                        cidade: cidade,
                        estado: estado
                    });
                }

                if(estados.indexOf(estado) == -1){
                    estados.push(estado);
                }
            });

            cidades.sort(function(a, b){
                return a.cidade > b.cidade ? 1 : -1;
            });
            
            cidades.forEach(function(item){
                let $option = $('<option>').val(item.cidade).html(item.cidade).attr('estado', item.estado);
                $selectCidades.append($option);
            });

            estados.sort().forEach((item) => {
                let $option = $('<option>').val(item).html(item);
                $selectEstados.append($option);
            });

            $selectCidades.on('change', function(){
                let cidade = $(this).val(),
                    estado = $(this).find('option:selected').attr('estado');

                $cards.each(function(){
                    let cidadeCard = $(this).attr('cidade');

                    if(cidade == '-1' || cidadeCard == cidade){
                        $(this).parent('div').show();
                    } else {
                        $(this).parent('div').hide();
                    }
                });

                _this.exibeMsgSemcontato();

                $selectEstados.val(estado);
            });

            $selectEstados.on('change', function(){

                let estado = $(this).val();
                
                $cards.each(function(){
                    let estadoCard = $(this).attr('estado');
                    
                    if(estado == '-1' || estadoCard == estado){
                        $(this).parent('div').show();
                    } else {
                        $(this).parent('div').hide();
                    }
                });

                _this.exibeMsgSemcontato();

                $selectCidades.val(-1);
            });

            $('div.card-representante .item-endereco').on('click', function(){
                let markerId = $(this).attr('marker_id'),
                    lat = $(this).attr('lat'),
                    lng = $(this).attr('lng');

                map.setZoom(17);
                map.setCenter({
                    lat: parseFloat(lat),
                    lng: parseFloat(lng)
                });

                for(let i=0;i<infoWindows.length;i++){
                    infoWindows[i].close();
                }
                
                new google.maps.event.trigger(markers[markerId], 'click');

                $('html').animate({
                    scrollTop: $("#map").offset().top - 100
                }, 1250);
            });

            $('body').on('click', 'a.ver-contatos', function(event){
                event.preventDefault();

                const arr_id = $(this).attr('arr_id');
                const $modal = $('#modal-contatos');

                const assistencia = rowaLocalizacoes.filter(item => item.rowa_id == arr_id)[0];

                //$modal.find('.modal-title').text(assistencia.nome);
                $modal.find('.modal-contatos-form-msg span').text(assistencia.nome);
                $modal.find('input#contatos-arr-id').val(arr_id);
                $modal.find('.modal-spinner, .alert, .modal-contatos-infos').hide(0);
                $modal.find('.modal-body, .modal-contatos-form, .modal-footer').show(0);
                
                $modal.modal({
                    show: true,
                    keyboard: false,
                    backdrop: 'static'
                });

                setTimeout(() => {
                    $modal.find('#contatos-nome').focus();
                }, 500);
            });

            $('body').on('click', 'a.contato-preview-link', function(event){
                event.preventDefault();

                const $this = $(this);
                const $parentUnit = $this.parents('.modal-contato-unit');
                const $completo = $parentUnit.find('a.contato-completo');

                const dados = {
                    ref_id: $this.attr('ref_id'),
                    title: $this.attr('title'),
                    text: $completo.text(),
                    link: $completo.attr('href'),
                    type: 'Click-Preview'
                };

                $parentUnit.find('div.contato-preview').remove();
                $completo.show(0);

                sendClickLog(dados);
            });

            $('body').on('click', 'a.contato-completo', function(event){
                const $this = $(this);

                const dados = {
                    ref_id: $this.attr('ref_id'),
                    title: $this.attr('title'),
                    text: $this.text(),
                    link: $this.attr('href'),
                    type: 'Click-Link'
                };

                sendClickLog(dados);
            });

            function sendClickLog(dados){
                $.ajax({
                    url: BASE_URL + '/assistencias/click',
                    type: 'POST',
                    dataType: 'json',
                    data: dados
                });
            }

            $('button#btn-solicita-contatos').on('click', function(){

                const dados = {
                    arr_id: $('input#contatos-arr-id').val().trim(),
                    nome: $('input#contatos-nome').val().trim(),
                    email: $('input#contatos-email').val().trim(),
                    telefone: $('input#contatos-telefone').val().trim()
                };

                if(dados.nome.length==0){
                    $('input#contatos-nome').val('').focus();
                    return;
                }

                if(dados.email.length==0 && dados.telefone.length==0){
                    $('input#contatos-email').val('').focus();
                    return;
                }

                const $form = $('#modal-contatos .modal-contatos-form');
                const $infos = $('#modal-contatos .modal-contatos-infos');
                const $spinner = $('#modal-contatos .modal-spinner');
                const $alert = $('#modal-contatos .alert');
                const $footer = $('#modal-contatos .modal-footer');

                $.ajax({
                    url: BASE_URL + '/assistencias/contatos',
                    type: 'POST',
                    dataType: 'json',
                    data: dados,
                    beforeSend: () => {
                        $alert.text('').hide(0);
                        $form.hide(0);
                        $spinner.show(0);
                    },
                    error: (jqXHR, textStatus, errorThrown) => {
                        $alert.html('Erro ao realizar a solicitação ao servidor.<br>Tente novamente mais tarde.<br>' + 'Código do Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                        $form.show(0);
                    },
                    success: (data, textStatus, jqXHR) => {
                        if(data.status) {
                            const ref_id = data.ref_id;

                            $infos.find('.nome').text(data.infos.nome);
                            $infos.find('.endereco').text(data.infos.endereco);
                            $infos.find('.cep').text('CEP ' + data.infos.cep);
                            $infos.find('.cidade').text(data.infos.cidade);

                            const $contatos = $infos.find('.contatos');
                            $contatos.html('');

                            data.infos.contatos.forEach(contato => {
                                const $newContatoUnit = $('<div class="modal-contato-unit">');

                                const $newContatoPreview = $('<div class="contato-preview">' + contato.texto.substr(0, 8) + '... <a class="contato-preview-link">Ver ' + contato.tipo.toLowerCase() + ' completo</a></div>');
                                $newContatoPreview.addClass('item-' + contato.tipo.toLowerCase());
                                $newContatoPreview.find('a')
                                    .attr('ref_id', ref_id)
                                    .attr('title', contato.tipo)
                                    .attr('href', '#ver-completo');
                                $newContatoUnit.append($newContatoPreview);

                                const $newContatoLink = $('<a class="contato-completo">' + contato.texto + '</a>');
                                $newContatoLink
                                    .attr('ref_id', ref_id)
                                    .attr('title', contato.tipo)
                                    .attr('href', contato.link)
                                    .attr('target', '_blank')
                                    .css('display', 'none')
                                    .addClass('item-' + contato.tipo.toLowerCase());
                                $newContatoUnit.append($newContatoLink);

                                $contatos.append($newContatoUnit);
                            });

                            $infos.show(0);

                            $footer.hide(0);
                        } else {
                            $alert.html(data.msg).show(0);
                            $form.show(0);
                        }
                    },
                    complete: () => {
                        $spinner.hide(0);
                    }
                });

            });

            window.intlTelInput($('#contatos-telefone')[0], {
                initialCountry: 'br',
                preferredCountries: ['br', 'ar', 'mx'],
                separateDialCode: true
            });

        },

        exibeMsgSemcontato: function(){

            let totalAssistenciaVisivel = $('div.tipo-assistencia:visible').length;
                totalVendedorVisivel = $('div.tipo-vendedor:visible').length;

            let msgAssistencia = $('.entre-em-contato-assistencia'),
                msgVendedor = $('.entre-em-contato-vendedor');

            if(totalAssistenciaVisivel == 0){
                msgAssistencia.show();
            } else {
                msgAssistencia.hide();
            }

            if(totalVendedorVisivel == 0){
                msgVendedor.show();
            } else {
                msgVendedor.hide();
            }

        }

    }

})().init();

function focusEnd(element) {
    element.focus();

    if(typeof(element.selectionStart) == 'number') {
        element.selectionStart = element.selectionEnd = element.value.length;
    } else if(typeof(element.createTextRange) != 'undefined') {
        const range = element.createTextRange();
        range.collapse(false);
        range.select();
    }
}