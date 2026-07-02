$(document).ready(function() {

    $('#arq_titulo').setFocus();

    let $divInputVideo = $('div#div-input-video');
    let $divsAgrupamento = $('div.div-agrupamento');

    $('select#arq_categoria').on('change', function(){
        let categoria = $(this).find('option:selected').val();

        if(categoria == 'Vídeos'){
            $divInputVideo.show();
            $divInputVideo.find('input').val('');
        } else {
            $divInputVideo.hide();
            $divInputVideo.find('input').val('');
        }

        if(categoria == 'Lançamentos'){
            $divsAgrupamento.show();
            $divsAgrupamento.find('input').val('');
        } else {
            $divsAgrupamento.hide();
            $divsAgrupamento.find('input').val('');
        }
    });

    let categoriaSelecionada = $('select#arq_categoria').find('option:selected').val();

    if(categoriaSelecionada == 'Vídeos'){
        $divInputVideo.show();
    } else if(categoriaSelecionada == 'Lançamentos'){
        $divsAgrupamento.show();
    }

    $('select#agrupamentos_referencia').on('change', function(){
        let agrupamento = $(this).find('option:selected').val();
        $('input#arq_agrupamento').val(agrupamento);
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

        if($('input#arq_titulo').val().length==0){
            exibeAlerta('Preencha o título do arquivo!');
            $('#arq_titulo').setFocus();
            return;
        }

        let acao = $('input#acao-frm-arquivo').val();

        let formData = new FormData($('form').get(0));

        let arquivoInput = $('input#arq_arquivo')[0];

        if(arquivoInput.files.length === 0 && acao === 'cadastrar'){
            exibeAlerta('Selecione o arquivo a ser enviado!');
            return;
        }

        if(arquivoInput.files.length !== 0){
            formData.append('arq_arquivo', arquivoInput.files[0]);
        }

        $.ajax({
            url: base_url + '/admin/arquivos/' + acao,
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
                    window.location.href = base_url + '/admin/arquivos';
                } else {
                    exibeAlerta(data.msg);
                    stopWait();
                }
            }
        });

    });

});