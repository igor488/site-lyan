$(document).ready(function(){

    $('div.admin-content table').DataTable({
        "paging": false,
        "info": false,
        "order": [[0, "desc"]],
        "columnDefs": [
            { "targets": 0, "width": "50px", className: "text-center" },
            { "targets": 1, "width": "50px", className: "text-center" },
            { "targets": 2 },
            { "targets": 3 },
            { "targets": 4 },
            { "targets": 5 },
            { "targets": 6 },
            { "targets": 7, className: "text-center" },
            { "targets": 8, className: "text-center" },
            { "targets": 9, className: "text-center" },
        ]
    });

    $('img.info-log').on('click', function(){

        let $modal = $('#modal-infos'),
            log_id = $(this).attr('log_id'),
            payload = $(this).parents('td').find('.json-payload').html();

        $modal.find('h5 span').html(log_id);
        $modal.find('.modal-body').html(payload);

        $modal.modal('show');

    });

});