$(document).ready(function () {

    $('#loj_cnpj').mask('00.000.000/0000-00', {reverse: true});

    const SPMaskBehavior = function (val) {
        return val.replace(/\D/g, '').length === 11 ? '(00) 00000-0000' : '(00) 0000-00009';
    }
    
    const spOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(SPMaskBehavior.apply({}, arguments), options);
        }
    };

    $('#loj_whatsapp').mask(SPMaskBehavior, spOptions);

    $('#loj_nome_fantasia').setFocus();

    $('#btn-form-go').on('click', function (ev) {
        ev.preventDefault();

        var _id = $('input[name="id"]').val();
        var _url = empty(_id) ? 'cadastrar' : 'atualizar';

        var fd = new FormData($('form').get(0));

        wait();

        const $alerta = $('div.alert');

        $alerta.text('').hide(0);

        $.ajax({
            type: 'POST',
            data: fd,
            contentType: false,
            processData: false,
            url: BASEURL + '/admin/lojistas/' + _url,
            cache: false,
            error: function(data) {
                $alerta.text(data.message).show(0);
                stopWait();
            },
            success: function(data) {
                if(data.status){
                    window.location.href = BASEURL + '/admin/lojistas'
                } else {
                    $alerta.text(data.message).show(0);
                    stopWait();
                }
            },
        });

    });

});