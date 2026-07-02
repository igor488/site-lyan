$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[0, "asc"]],
        "columnDefs": [
            { "targets": 0, className: "text-center", "width": "10px" },
            { "targets": 1 },
            { "targets": 2, className: "text-center", "width": "10px" },
            { "targets": 3, className: "text-center", "sType": "date-time-br" },
            { "targets": 4, className: "text-center", "sType": "date-time-br" },
            { "targets": 5, className: "text-center", "orderable": false },
        ]
    });

    let $deleteModal = $('#modalDelete');

    $('img.delete').on('click', function(){
        let nov_id = $(this).attr('data-nov_id');
        let nov_titulo = $(this).parents('tr').find('td.nov_titulo').html();
        $deleteModal.find('h5 span').html(nov_id);
        $deleteModal.find('.modal-body span').html(nov_titulo);
        $deleteModal.find('button#btn-delete-ok').attr('data-nov_id', nov_id);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');
    });

    $('button#btn-delete-ok').on('click', function(){

        let nov_id = $(this).attr('data-nov_id'),
            $modalAlert = $deleteModal.find('div.alert'),
            $spinner = $deleteModal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/novidades/deletar/' + nov_id,
            type: 'DELETE',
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