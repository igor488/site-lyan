$(document).ready(function() {

    $('#arr_nome').setFocus();

    let funcRemoveParent = function(_this){
        $(_this).parents('div.row').remove();
    }

    $('#btns-contatos button').on('click',function(){
        let tipo = $(this).attr('tipo');
        let modelo = $('div#modelo-contato').html();
        let $lista = $('div.lista-contatos');
        
        $lista.prepend(modelo);

        let $added = $lista.find('div:first');
        
        $added.find('label').html(tipo);
        $added.find('input[type="text"]').attr('tipo',tipo);
        $added.find('img.delete-contato').on('click', function() {
            funcRemoveParent(this);
        });

        let inputValue = $added.find('input[type="text"]').eq(0);

        if(tipo=='E-mail') {
            inputValue.attr('placeholder','contato@bombasrowa.com.br');
        } else {
            inputValue.attr('placeholder','(11) 98765-4321');
        }

        inputValue.focus();
    });

    $('img.delete-contato').on('click', function() {
        funcRemoveParent(this);
    });

    $('input#arr_geo_latitude, input#arr_geo_longitude').on('keyup',function(){
        let value = $(this).val();
        value = value.replace(/[^0-9\.,-]/g,'').replace(/,/g,'.');
        $(this).val(value);
    });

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

        let nome = $('input#arr_nome').val().trim();

        if(nome.length === 0){
            exibeAlerta('Informar o nome!');
            $('input#arr_nome').focus();
            return;
        }

        let acao = $('input#acao-frm-representante').val();

        let dataFrm = {
            arr_id: $('input#arr_id').val(),
            arr_nome: $('input#arr_nome').val(),
            arr_tipo: $('select#arr_tipo option:selected').attr('value'),
            arr_endereco: $('input#arr_endereco').val(),
            arr_cep: $('input#arr_cep').val(),
            arr_id_cidade: $('select#arr_id_cidade option:selected').attr('value'),
            arr_geo_latitude: $('input#arr_geo_latitude').val(),
            arr_geo_longitude: $('input#arr_geo_longitude').val(),
            arr_contatos: {}
        };

        //Contatos
        $('div.lista-contatos .row input').each(function(){
            let tipo = $(this).attr('tipo');
            let value = $(this).val();

            if(!dataFrm.arr_contatos[tipo]){
                dataFrm.arr_contatos[tipo] = [];
            }
            
            dataFrm.arr_contatos[tipo].push(value);
        });

        $.ajax({
            url: base_url + '/admin/representantes/' + acao,
            type: 'POST',
            dataType: 'json',
            data: dataFrm,
            beforeSend: () => {
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if(data.status){
                    window.location.href = base_url + '/admin/representantes';
                } else {
                    exibeAlerta(data.msg);
                    stopWait();
                }
            }
        });

    });

});