function exibeAlerta(txt){

    let $alerta = $('div.alert').eq(0);

    if(!txt){
        $alerta.html('').hide();
    } else {
        $alerta.html(txt).show();
        $('main').scrollTop(0);
    }

}

$(document).ready(function () {

    $('#btn-atualizar-dados').on('click', function(){
      
        $.ajax({
            url: base_url + '/admin/appmobile/update-json',
            type: 'GET',
            dataType: 'json',
            cache: false,
            beforeSend: () => {
                exibeAlerta(false);
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if (data.status) {
                    stopWait();

                    let vermelho = '#dc3545';
                    let azul = '#4e35dc';
                    let txt = '';
                    let newTxt = '';

                    //Contatos
                    txt = $('#hash-contatos span').text().replace('<b>','').replace('</b>','');
                    newTxt = data.hashes_file.hashes.contatos;
                    newTxt = newTxt.substring(0, newTxt.length - 4) + '<b>' + newTxt.substring(newTxt.length-4) + '</b>';
                    $('#hash-contatos span').html(newTxt).css({'color': txt == data.hashes_file.hashes.contatos ? azul : vermelho});

                    //Imagens
                    txt = $('#hash-imagens span').text().replace('<b>','').replace('</b>','');
                    newTxt = data.hashes_file.hashes.imagens;
                    newTxt = newTxt.substring(0, newTxt.length - 4) + '<b>' + newTxt.substring(newTxt.length-4) + '</b>';
                    $('#hash-imagens span').html(newTxt).css({'color': txt == data.hashes_file.hashes.imagens ? azul : vermelho});

                    //Produtos
                    txt = $('#hash-produtos span').text().replace('<b>','').replace('</b>','');
                    newTxt = data.hashes_file.hashes.produtos;
                    newTxt = newTxt.substring(0, newTxt.length - 4) + '<b>' + newTxt.substring(newTxt.length-4) + '</b>';
                    $('#hash-produtos span').html(newTxt).css({'color': txt == data.hashes_file.hashes.produtos ? azul : vermelho});

                    let d = new Date(data.hashes_file.last_update);

                    $('#hash-data span').text(
                            (d.getDate() > 9 ? '' : '0') + d.getDate() + '/' + ((d.getMonth() + 1) > 9 ? '' : '0') + (d.getMonth() + 1) + '/' + d.getFullYear() +
                            ' ' + (d.getHours() > 9 ? '' : '0') + d.getHours() + ':' + (d.getMinutes() > 9 ? '' : '0') + d.getMinutes() + ':' + d.getSeconds()
                        ).css({'color': vermelho});

                    $('div.alert-success').html('Bandos de dados atualizados com sucesso!').show();
                    
                } else {
                    exibeAlerta(data.message);
                    stopWait();
                }
            }
        });

    });

});