$(document).ready(function() {
    $('div.admin-content table').DataTable({
        "paging": false,
        "info": false,
        "order": [[2, 'asc']],
        "columnDefs": [
            { "targets": 0, "width": "50px", className: "text-center" },
            { "targets": 1 },
            { "targets": 2, className: "text-center" },
            { "targets": 3, className: "text-center" },
            { "targets": 4, className: "text-center" },
            { "targets": 5, "orderable": false, className: "text-center" }
        ]
    });

    $('img.edit-faq').on('click', function() {
        let id_faq = $(this).attr('id_faq');
        window.location.href = BASEURL+'/admin/faq/editar/' + id_faq;
    });

    let $deleteModal = $('#modalDelete');

    $('img.delete-faq').on('click', function(){
        let id_faq = $(this).attr('id_faq');
        $deleteModal.find('button#btn-delete-ok').attr('id_faq', id_faq);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');
    });

    $('button#btn-delete-ok').on('click', function(){

        let id_faq = $(this).attr('id_faq'),
            $modalAlert = $deleteModal.find('div.alert'),
            $spinner = $deleteModal.find('div.spinner');

        $.ajax({
            url: base_url + '/admin/faq/deletar/' + id_faq,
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
                } else {
                    $modalAlert.html('Erro: ' + data.msg).show();
                    $spinner.hide();
                    $deleteModal.find('button').removeAttr('disabled');
                }
            }
        });

    });

});