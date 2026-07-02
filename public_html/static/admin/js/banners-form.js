$(document).ready(function() {

    $('#ban_titulo').setFocus();

    let exibeAlerta = function(txt){

        let $alerta = $('div.alert');

        if(!txt){
            $alerta.html('').hide();
        } else {
            $alerta.html(txt).show();
            $('main').scrollTop(0);
        }

    }

    $('button#btn-form-go').on('click', function(){

        exibeAlerta(false);

        let acao = $('input#acao-frm-banner').val();

        let formData = new FormData($('form').get(0));
        
        if(acao == 'cadastrar'){

            if($('input#ban_arquivo')[0].files.length!=1){
                exibeAlerta('Selecione um arquivo!');
                return;
            }

            formData.append('ban_arquivo', $('input#ban_arquivo')[0].files[0]);
        }

        $.ajax({
            url: base_url + '/admin/banners/' + acao,
            type: 'POST',
            dataType: 'json',
            processData: false,
            contentType: false,
            cache: false,
            data: formData,
            beforeSend: () => {
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if( data.status ){
                    window.location.href = base_url + '/admin/banners';
                } else {
                    exibeAlerta(data.message);
                    stopWait();
                }
            }
        });

    });

});