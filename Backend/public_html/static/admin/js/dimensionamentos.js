$(document).ready(function() {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [
            [5, "desc"]
        ],
        "columnDefs": [
            { "targets": 0, "width": "50px", className: "text-center" },
            { "targets": 1 },
            { "targets": 2 },
            { "targets": 3, "orderable": false },
            { "targets": 4, className: "text-center" },
            { "targets": 5, className: "text-center", "sType": "date-br" },
            { "targets": 6, "orderable": false, className: "text-center" },
            { "targets": 7, "orderable": false, className: "text-center" }
        ]
    });

    $('img.infos-dim').on('click', function() {

        let cdim_id = $(this).attr('cdim_id');

        let $modal = $('#modal-infos');
        let $spinner = $modal.find('#spinner');
        let $modalAlert = $modal.find('div.alert');
        let $modalBody = $modal.find('div.modal-body');

        //Ajax
        $.ajax({
            url: base_url + '/admin/dimensionamentos/infos/' + cdim_id,
            type: 'get',
            dataType: 'json',
            beforeSend: () => {
                $spinner.show();
                $modal.find('h5 span').html(cdim_id);
                $modalBody.hide();
                $modalAlert.hide();
                $modal.modal('show');
            },
            error: (jqXHR, textStatus, errorThrown) => {
                $modalAlert.html('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
            },
            success: (data, textStatus, jqXHR) => {
                if (data.status) {
                    //Preencher a tabela
                    for (var campo in data.dimensionamentos) {

                        let value = data.dimensionamentos[campo];

                        if (campo == 'cdim_infos') {
                            let table = '',
                                jsonInfo = JSON.parse(value);

                            table = '<strong>Vazão:</strong> ' + jsonInfo.vazaoTotal + '<br>' +
                                '<strong>Total de produtos listados:</strong> ' + (jsonInfo.totalProdutos || '-') + '<br>' +
                                '<hr><strong>Quantidades:<br></strong>' +
                                '<ul>' +
                                '<li><strong>Banheiro lavabo:</strong> ' + (jsonInfo.quantidades?.banheiro_lavabo || '-') + '</li>' +
                                '<li><strong>Banheiro chuveiro:</strong> ' + (jsonInfo.quantidades?.banheiro_chuveiro || '-') + '</li>' +
                                '<li><strong>Banheiro ducha panelão:</strong> ' + (jsonInfo.quantidades?.banheiro_ducha_panelao || '-') + '</li>' +
                                '<li><strong>Torneira cozinha:</strong> ' + (jsonInfo.quantidades?.torneira_cozinha || '-') + '</li>' +
                                '<li><strong>Máquina lava louça:</strong> ' + (jsonInfo.quantidades?.maquina_lava_louca || '-') + '</li>' +
                                '<li><strong>Máquina lavar roupa:</strong> ' + (jsonInfo.quantidades?.maquina_lavar_roupa || '-') + '</li>' +
                                '</ul>' +
                                '<hr><strong>Resultado:</strong><br>';

                            for (let pressao in jsonInfo.resultado) {

                                if(jsonInfo.resultado[pressao].produtos.length == 0){
                                    continue;
                                }

                                table += '<strong>' + jsonInfo.resultado[pressao].titulo + '</strong><ul>';
                                for (let produto in jsonInfo.resultado[pressao].produtos) {
                                    table += '<li>' + jsonInfo.resultado[pressao].produtos[produto].produto + '</li>';
                                }
                                table += '</ul><hr>';
                            };
                            
                            if(jsonInfo.origem){
                                value = table;
                                value += '<strong>Versão da origem: </strong>' + jsonInfo.origem;
                            } else {
                                value = table.slice(0, -4);
                            }
                            
                            if(jsonInfo.msg){
                                value += '<br>' + jsonInfo.msg;
                            }
                        }

                        $modalBody.find('table td.' + campo).html(value);
                    }

                    $modalBody.show();
                } else {
                    $modalAlert.html('Erro: ' + data.message).show();
                }
            },
            complete: () => {
                $spinner.hide();
            }
        });

    });

    let $deleteModal = $('#modalDelete');

    $('img.delete').on('click', function(){
        let cdim_id = $(this).attr('cdim_id');
        $deleteModal.find('h5 span').html(cdim_id);
        $deleteModal.find('.modal-body span').html(cdim_id);
        $deleteModal.find('button#btn-delete-ok').attr('cdim_id', cdim_id);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');
    });

    $('button#btn-delete-ok').on('click', function(){

        let cdim_id = $(this).attr('cdim_id'),
            $modalAlert = $deleteModal.find('div.alert'),
            $spinner = $deleteModal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/dimensionamentos/deletar/' + cdim_id,
            type: 'delete',
            dataType: 'json',
            beforeSend: () => {
                $spinner.show();
                $modalAlert.hide();
                $deleteModal.find('button').attr('disabled','true');
            },
            error: (jqXHR, textStatus, errorThrown) => {
                $modalAlert.html('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                $spinner.hide();
                $deleteModal.find('button').removeAttr('disabled');
            },
            success: (data, textStatus, jqXHR) => {
                if( data.status ){
                    window.location.reload();
                }else{
                    $modalAlert.html('Erro: ' + data.msg).show();
                    $spinner.hide();
                    $deleteModal.find('button').removeAttr('disabled');
                }
            }
        });

    });

});