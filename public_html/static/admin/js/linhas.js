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
            { "targets": 5, "orderable": false, className: "text-center" }
        ]
    });

    $('img.edit-linha').on('click', function() {
        var id_linha = $(this).attr('id_linha');
        window.location.href = BASEURL+'/admin/linhas/editar/' + id_linha;
    });

    $('img.delete-linha').on('click', function() {
        var _this = $(this);
        var id_linha = _this.attr('id_linha');

        $.ajax({
            type: 'GET',
            url: BASEURL+'/admin/linhas/deletar/'+id_linha,
            cache: false,
            success: function( data ){
                if( data.status ){
                    alert( data.message );
                    _this.parents( '.data-row' ).remove();
                }else{
                    alert( data.message );
                }
            },
            error: function(){}
        });

    });
});