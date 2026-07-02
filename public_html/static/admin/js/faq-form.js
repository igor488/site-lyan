$(document).ready(function() {

    $('#faq_titulo').setFocus();

    $('#summernote').summernote({
        tabsize: 2,
        height: 'auto',
        toolbar: [
            ['fontsize', ['fontsize']],
            ['font', ['bold', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['codeview']]
        ],
        imageAttributes: {
            icon: '<i class="note-icon-pencil"/>',
            removeEmpty: true,
            manageAspectRatio: true
        },
        lang: 'pt-BR',
        popover: {
            image: [
                ['imagesize', ['resizeFull', 'resize75', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
                //['float', ['floatLeft', 'floatRight', 'floatNone']],
                ['remove', ['removeMedia']],
                ['custom', ['imageAttributes']],
            ],
        }
    });

    let exibeAlerta = function(txt) {

        let $alerta = $('div.alert');

        if (!txt) {
            $alerta.html('').hide();
        } else {
            $alerta.html(txt).show();
            $('main').scrollTop(0);
        }

    }

    $('#btn-form-go').on('click', function() {

        exibeAlerta(false);

        if ($('input#faq_titulo').val().length === 0) {
            exibeAlerta('Preencha o título da FAQ!');
            return;
        }

        let acao = $('input#acao-frm-faq').val();

        let faq_id = $('#faq_id').val();
        let faq_titulo = $('#faq_titulo').val();
        let faq_ordem = $('#faq_ordem').val();
        let faq_texto = $('#summernote').summernote('code');

        $.ajax({
            url: base_url + '/admin/faq/' + acao,
            type: 'POST',
            dataType: 'json',
            cache: false,
            data: {
                faq_id,
                faq_titulo,
                faq_ordem,
                faq_texto
            },
            beforeSend: () => {
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if (data.status) {
                    window.location.href = base_url + '/admin/faq';
                } else {
                    exibeAlerta(data.message);
                    stopWait();
                }
            }
        });

    });

});