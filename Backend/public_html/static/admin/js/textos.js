$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[1, "asc"]],
        "columnDefs": [
            { "targets": 0, "width": "10px", className: "text-center" },
            { "targets": 1 },
            { "targets": 2, className: "text-center" },
            { "targets": 3, className: "text-center", "sType": "date-time-br" },
            { "targets": 4, "orderable": false, className: "text-center" },
        ]
    });

    $('#summernote').summernote({
        tabsize: 2,
        height: 300,
        toolbar: [
            ['fontsize', ['fontsize']],
            ['font', ['bold', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol']],
            ['insert', ['link']],
            ['view', ['codeview']]
        ]
    });

    let $modal = $('#modal-edit-texto');
    let $modalAlert = $modal.find('div.alert');
    let $button = $modal.find('button#btn-salvar');
    let $txtInput = $modal.find('.edit-txt input');

    $modal.on('show.bs.modal', function (e) {
        $modalAlert.html('').hide();
    });
    $modal.on('shown.bs.modal', function (e) {
        if($button.attr('txt_tipo') === 'html'){
            $('#summernote').summernote('focus');
        } else {
            $txtInput.setFocus();
        }
    });
    $modal.on('hidden.bs.modal', function (e) {
        $modalAlert.html('').hide();
    });

    $('img.edit').on('click', function(){
        let txt_id = $(this).attr('txt_id');

        $.ajax({
            url: base_url + '/admin/textos/dados/'+txt_id,
            type: 'get',
            dataType: 'json',
            beforeSend: () => {
                //
            },
            error: (jqXHR, textStatus, errorThrown) => {
                // 
            },
            success: (data, textStatus, jqXHR) => {
                if(data.status){
                    let txt_tipo = data.infos.txt_tipo;
                    let txt_valor = data.infos.txt_valor;
                    let txt_descricao = data.infos.txt_descricao;

                    $button.attr('txt_id', txt_id);
                    $button.attr('txt_tipo', txt_tipo);

                    $modal.find('h5 span').html(txt_id);
                    $modal.find('.descricao-texto').eq(0).html(txt_descricao);

                    let $txtDiv = $modal.find('.edit-txt');
                    let $htmlDiv = $modal.find('.edit-html');

                    if(txt_tipo === 'html'){
                        $('#summernote').summernote('code', txt_valor);
                        $txtDiv.hide();
                        $htmlDiv.show();
                    } else {
                        $txtInput.val(txt_valor);
                        $txtDiv.show();
                        $htmlDiv.hide();
                    }

                    let $modalDialog = $modal.find('.modal-dialog');
                    
                    if(txt_tipo === 'html'){
                        $modalDialog.addClass('modal-html');
                    } else {
                        $modalDialog.removeClass('modal-html');
                    }

                    $modal.modal('show');
                } else {
                    $modalAlert.html('Erro: ' + data.message).show();
                }
            },
            complete: () => {
                // 
            }
        });

    });

    $('button#btn-salvar').on('click', function(){
        let txt_id = $(this).attr('txt_id');
        let txt_tipo = $(this).attr('txt_tipo');

        let txt_valor;
        
        if(txt_tipo == 'html'){
            txt_valor = $('#summernote').summernote('code');
        } else {
            txt_valor = $txtInput.val();
        }

        // let $modalAlert = $modal.find('div.alert');
        let $spinner = $modal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/textos/atualizar',
            type: 'post',
            dataType: 'json',
            data: {
                'txt_id': txt_id,
                'txt_valor': txt_valor
            },
            beforeSend: () => {
                $spinner.show();
                $modalAlert.hide();
                $modal.find('button').attr('disabled','true');
            },
            error: (jqXHR, textStatus, errorThrown) => {
                $modalAlert.html('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText).show();
                $spinner.hide();
                $modal.find('button').removeAttr('disabled');
            },
            success: (data, textStatus, jqXHR) => {
                if (data.status) {
                    window.location.reload();
                } else {
                    $modalAlert.html('Erro: ' + data.message).show();
                    $spinner.hide();
                    $modal.find('button').removeAttr('disabled');
                }
            }
        });

    });

});