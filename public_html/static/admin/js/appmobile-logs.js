$(document).ready(function(){

    $('div.admin-content table').eq(0).DataTable({
        "paging": false,
        "info": false,
        "order": [[0, "ASC"]],
        "columnDefs": [
            { "targets": 0, className: "text-center", "width": "10px" },
            { "targets": 1, className: "text-center", "width": "20px" },
            { "targets": 2 },
            { "targets": 3 },
            { "targets": 4, className: "text-center" },
            { "targets": 5, className: "text-center" },
            { "targets": 6, className: "text-center" },
            { "targets": 7, className: "text-center", "sType": "date-time-br" }
        ]
    });

});