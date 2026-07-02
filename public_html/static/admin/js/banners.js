$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[0, "asc"]],
        "columnDefs": [
            { "targets": 0, className: "text-center", "width": "10px" },
            { "targets": 1, className: "text-center", "width": "20px", "orderable": false },
            { "targets": 2, className: "text-center", "width": "20px" },
            { "targets": 3 },
            { "targets": 4, className: "text-center" },
            { "targets": 5, className: "text-center", "orderable": false },
            { "targets": 6, className: "text-center" },
            { "targets": 7, className: "text-center", "sType": "date-time-br" },
            { "targets": 8, className: "text-center", "sType": "date-time-br" },
            { "targets": 9, className: "text-center", "orderable": false },
        ]
    });

    let $previewModal = $('#modal-preview-banner');
    let $deleteModal = $('#modalDelete');

    $('img.preview').on('click', function(){

        let ban_id = $(this).attr('ban_id'),
            ban_caminho_imagem = $(this).attr('ban_caminho_imagem'),
            img = $('<img>').attr('src', ban_caminho_imagem);

        $previewModal.find('h5 span').html(ban_id);
        $previewModal.find('div.img-preview').html(img);

        $previewModal.modal('show');
    });

    $('img.delete').on('click', function(){
        let ban_id = $(this).attr('ban_id');
        $deleteModal.find('h5 span, .modal-body span').html(ban_id);
        $deleteModal.find('button#btn-delete-ok').attr('ban_id', ban_id);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');
    });

    $('button#btn-delete-ok').on('click', function(){

        let ban_id = $(this).attr('ban_id'),
            $modalAlert = $deleteModal.find('div.alert'),
            $spinner = $deleteModal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/banners/deletar/' + ban_id,
            type: 'GET',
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
                if (data.status) {
                    window.location.reload();
                } else {
                    $modalAlert.html('Erro: ' + data.msg).show();
                    $spinner.hide();
                    $deleteModal.find('button').removeAttr('disabled');
                }
            }
        });

    });

});