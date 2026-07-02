$(document).ready(function() {

    $('#nov_titulo').setFocus();

    $('input#nov_titulo').on('blur', function() {
        let _acao = $('input#acao-frm-novidade').val();

        if (_acao == 'atualizar') {
            _data = { name: $('input#nov_titulo').val(), id: $('input#novidade_id').val() };
        } else {
            _data = { name: $('input#nov_titulo').val() };
        }

        $.ajax({
            type: 'GET',
            url: BASEURL + '/admin/novidades/slug',
            data: _data,
            cache: false,
            success: function(data) {
                if (data.status) {
                    $('input#nov_slug').val(data.message);
                }
            },
            error: function() {}
        });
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

    $('button#btn-form-go').on('click', function() {

        exibeAlerta(false);

        if ($('input#nov_titulo').val().length === 0) {
            exibeAlerta('Preencha o título da novidade!');
            return;
        }

        let acao = $('input#acao-frm-novidade').val();

        let formData = new FormData($('form').get(0));

        let nov_texto = $('#summernote').summernote('code');
        formData.append('nov_texto', nov_texto);

        let $inputFileImg = $('input#nov_imagem_destaque_caminho');

        $.ajax({
            url: base_url + '/admin/novidades/' + acao,
            type: 'POST',
            dataType: 'json',
            processData: false,
            contentType: false,
            cache: false,
            data: formData,
            beforeSend: () => {
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if (data.status) {
                    window.location.href = base_url + '/admin/novidades';
                } else {
                    exibeAlerta(data.message);
                    stopWait();
                }
            }
        });

    });

    $('#nov_imagem_destaque_caminho').on('change', function(event) {
        var output = document.getElementById('image-preview');

        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src);
        }
    });
});