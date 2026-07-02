$(document).ready(function () {

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[1, "asc"]],
        "columnDefs": [
            { "targets": 0, className: "text-center" },
            { "targets": 1 },
            { "targets": 2, className: "text-center" }
        ]
    });

});