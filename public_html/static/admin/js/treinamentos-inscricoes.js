$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[1, "asc"]],
        "columnDefs": [
            { "targets": 0, "width": "10px", className: "text-center" },
            { "targets": 1 },
            { "targets": 2 },
            { "targets": 3 },
            { "targets": 4 },
            { "targets": 5 },
            { "targets": 6, className: "text-center" },
            { "targets": 7, className: "text-center", "sType": "date-time-br" },
            { "targets": 8, "orderable": false, className: "text-center" },
        ]
    });

    let $deleteModal = $('#modalDelete');

    $('img.delete').on('click', function(){
        let ins_id = $(this).attr('ins_id');
        let tre_titulo = $(this).parents('tr').find('td.ins_nome').html();
        $deleteModal.find('h5 span').html(ins_id);
        $deleteModal.find('.modal-body span').html(tre_titulo);
        $deleteModal.find('button#btn-delete-ok').attr('ins_id', ins_id);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');
    });

    $('button#btn-delete-ok').on('click', function(){

        let ins_id = $(this).attr('ins_id'),
            $modalAlert = $deleteModal.find('div.alert'),
            $spinner = $deleteModal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/treinamentos/inscricoes/deletar/' + ins_id,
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