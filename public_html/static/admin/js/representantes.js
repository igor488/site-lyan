$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[5, "asc"]],
        "columnDefs": [
            { "targets": 0, "width": "10px", className: "text-center" },
            { "targets": 1, className: "text-center" },
            { "targets": 2 },
            { "targets": 3 },
            { "targets": 4, className: "text-center", "sType": "date-time-br" },
            { "targets": 5, "orderable": false, className: "text-center" },
        ]
    });

    $('img.edit').on('click', function() {
        let arr_id = $(this).attr('arr_id');
        window.location.href = base_url + '/admin/representantes/editar/' + arr_id;
    });

    $('img.delete').on('click', function() {
        let arr_id = $(this).attr('arr_id'),
            parent_tr = $(this).parents('tr'),
            arr_nome = parent_tr.find('td.arr_nome').eq(0).html(),
            arr_tipo = parent_tr.find('td.arr_tipo').eq(0).html();

        let $modal = $('#modalDelete');
            
        $modal.find('h5 span').html(arr_tipo);
        $modal.find('div.modal-body span').html(arr_nome);
        $modal.find('div.alert').hide();

        $modal.find('button#btn-delete-ok').attr('arr_id',arr_id);

        $modal.modal();
    });

    $('#modalDelete button#btn-delete-ok').on('click', function() {
        let arr_id = $(this).attr('arr_id');

        let $modal = $('#modalDelete'),
            $modalAlert = $modal.find('div.alert'),
            $spinner = $modal.find('div#spinner');

        $.ajax({
            url: base_url + '/admin/representantes/deletar/' + arr_id,
            type: 'GET',
            dataType: 'json',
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
                if ( data.status ) {
                    window.location.reload();
                } else {
                    $modalAlert.html('Erro: ' + data.msg).show();
                }
            }
        });

    });

});