$(document).ready(function() {

    $('#tre_titulo').setFocus();

    changeFormByType();

    $( '#tre_tipo' ).on( 'change', function(){
        changeFormByType();
    });

    $('input#tre_data').datepicker({
        format: 'dd/mm/yyyy',
        language: 'pt-BR',
        daysOfWeekHighlighted: "0,6"
    });

    let $ulProdutos = $('ul.produtos-relacionados');

    let funcDelete = function($this){
        $this.parents('li').remove();
    }

    $ulProdutos.find('li img').on('click', function(){
        funcDelete($(this));
    });

    $('select#db-produtos').on('change', function(){
        let pro_id = $(this).find('option:selected').val(),
            pro_nome = $(this).find('option:selected').html(),
            $li = $('<li>'),
            $imgDelete = $('<img>');

        this.selectedIndex = 0;

        if(pro_id == -1){
            return;
        }

        let numSelecionados = $ulProdutos.find('li[pro_id="' + pro_id + '"]').length;
        if(numSelecionados!=0){
            alert('Produto já selecionado!');
            return;
        }

        $imgDelete.attr('src', base_url + '/static/admin/images/icon-delete.png');
        $imgDelete.on('click', function(){
            funcDelete($(this));
        })

        $li.attr('pro_id', pro_id).html(pro_nome);
        $li.append($imgDelete);

        $ulProdutos.append($li);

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

        if($('input#tre_titulo').val().length==0){
            exibeAlerta('Preencha o título do treinamento!');
            return;
        }

        var _type = $( '#tre_tipo' ).val();

        if( _type!='Aberto' && $('input#tre_data').val().length==0 ){
            exibeAlerta('Preencha a data do treinamento!');
            return;
        }

        let acao = $('input#acao-frm-treinamento').val();

        let formData = new FormData($('form').get(0));

        $ulProdutos.find('li').each(function(){
            formData.append('produtos_relacionados[]', $(this).attr('pro_id'));
        })

        $.ajax({
            url: base_url + '/admin/treinamentos/' + acao,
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
                    window.location.href = base_url + '/admin/treinamentos';
                } else {
                    exibeAlerta(data.msg);
                    stopWait();
                }
            }
        });

    });

    function changeFormByType(){
        var _type = $( '#tre_tipo' ).val();

        if( _type=='Aberto' ){
            $( '#tre_duracao_horas' ).parents( '.form-group' ).hide();
            $( '#tre_data' ).parents( '.form-group' ).hide();
            $( '#tre_hora' ).parents( '.form-group' ).hide();

            $( '#tre_link_youtube' ).parents( '.form-group' ).show();
        }else{
            $( '#tre_link_youtube' ).parents( '.form-group' ).hide();

            $( '#tre_duracao_horas' ).parents( '.form-group' ).show();
            $( '#tre_data' ).parents( '.form-group' ).show();
            $( '#tre_hora' ).parents( '.form-group' ).show();
        }
    }
});