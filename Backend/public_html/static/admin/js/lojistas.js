var executeDeleteFn = () => {};

const $deleteModal = $('#modalDelete');

$deleteModal.on('hidden.bs.modal', function () {
    executeDeleteFn = () => {};
});

$(document).ready(function() {
    $('div.admin-content table').DataTable({
        "paging": false,
        "info": false,
        "order": [[2, 'desc'],[1, 'asc']],
        "columnDefs": [
            { "targets": 0, "width": "50px", className: "text-center" },
            { "targets": 1 },
            { "targets": 2 },
            { "targets": 3, className: "text-center" },
            { "targets": 4, className: "text-center" },
            { "targets": 5, className: "text-center" },
            { "targets": 6, "orderable": false, className: "text-center" }
        ]
    });

    $('img.edit-lojista').on('click', function() {
        var loj_id = $(this).attr('loj_id');
        window.location.href = BASEURL+'/admin/lojistas/editar/' + loj_id;
    });

    $('#btn-delete-ok').on('click', () => { executeDeleteFn() });

    $('img.delete-lojista').on('click', function() {

        const _this = $(this) ;
        let loj_id = _this.attr('loj_id');
        let nome_fantasia = _this.parents('tr').find('td.loj_nome_fantasia').text();

        $deleteModal.find('h5 span').html(loj_id);
        $deleteModal.find('.modal-body span').text(nome_fantasia);
        $deleteModal.find('button#btn-delete-ok').attr('loj_id', loj_id);
        $deleteModal.find('div.alert').hide();
        $deleteModal.modal('show');

        executeDeleteFn = () => {

            $.ajax({
                type: 'GET',
                url: BASEURL + '/admin/lojistas/deletar/' + loj_id,
                cache: false,
                success: function(data){
                    if(data.status){
                        _this.parents('tr').remove();
                        $deleteModal.modal('hide');
                    } else {
                        $deleteModal.find('div.alert').text(data.message).show();
                    }
                },
                error: function(err){
                    console.log('Error: ', err)
                }
            });

        }

    });
});