$(document).ready(function() {

    $('input[type="number"]').onlyNumbers();

    $('#pro_nome').setFocus();

    $( 'input#pro_nome' ).on( 'blur',function(){

        let _acao = $('input#acao-frm-produto').val();
        let _data = null;

        if( _acao=='atualizar' ){
            _data = { name:$( 'input#pro_nome' ).val(), id:$( 'input#produto_id' ).val() };
        }else{
            _data = { name:$( 'input#pro_nome' ).val() };
        }

        $.ajax({
            type: 'GET',
            url: BASEURL+'/admin/produtos/slug',
            data: _data,
            cache: false,
            success: function( data ){
                if( data.status ){
                    $( 'input#pro_slug' ).val( data.message );
                }
            },
            error: function(){}
        });
    });

    $('#summernote').summernote({
        tabsize: 2,
        height: 300,
        toolbar: [
            ['font', ['bold', 'underline', 'clear']],
            ['font', ['strikethrough', 'superscript', 'subscript']],
            ['para', ['ul', 'ol']],
            ['insert', ['link','picture']],
            ['view', ['codeview']]
        ]
    });

    let exibeAlerta = function(txt){
        let $alerta = $('div.alert');

        if(!txt){
            $alerta.html('').hide();
        } else {
            $alerta.html(txt).show();
            $('main').scrollTop(0);
        }
    }

    let $ulProdutos = $('ul.produtos-relacionados');

    let funcDelete = function($this){
        let tooltipId = $this.attr('aria-describedby');
        $this.parents('li').remove();
        $('#' + tooltipId).remove();
    }

    $ulProdutos.find('li img').on('click', function(){
        funcDelete($(this));
    });

    $('select#db-produtos').on('change', function(){
        let pro_id = $(this).find('option:selected').val(),
            pro_nome = $(this).find('option:selected').html(),
            $li = $('<li>'),
            $imgDelete = $('<img>');

        this.selectedIndex = 0;

        if(pro_id == -1){
            return;
        }

        let numSelecionados = $ulProdutos.find('li[pro_id="' + pro_id + '"]').length;
        if(numSelecionados!=0){
            alert('Produto já selecionado!');
            return;
        }

        $imgDelete.attr('src', base_url + '/static/admin/images/icon-delete.png');
        $imgDelete.on('click', function(){
            funcDelete($(this));
        })

        $li.attr('pro_id', pro_id).html(pro_nome);
        $li.append($imgDelete);

        $ulProdutos.append($li);

    });

    function limparFileInputsVazios(){
        $('div.img-arq-produto div.form-group .input-new-file').each(function(){
            let selectedFiles = $(this).find('input')[0].files.length;
            if(selectedFiles == 0){
                $(this).remove();
            }
        });
    }

    $('div.itens-cadastrados-imagens img').on('click', function(){
        let _this = $(this);

        if(_this.hasClass('excluir')){
            _this.removeClass('excluir');
        } else {
            _this.addClass('excluir');
        }
    });

    $('div.itens-cadastrados-arquivos table tr td:last-child img').on('click', function(){
        let $tr = $(this).parents('tr');

        if($tr.hasClass('excluir')){
            $tr.removeClass('excluir');
        } else {
            $tr.addClass('excluir');
        }
    });

    function criaInput(formatoAceito, tipo){
        let $div = $('<div class="row input-new-file">');
        let $divInput = $('<div class="col-' + (tipo == 'arquivo' ? 5 : 11) + '">');
        let $divDelete = $('<div class="col-1">');

        let $newFileInput = $('<input type="file" class="form-control" accept="' + formatoAceito + '">');
        let $imgDelete = $('<img src="' + base_url + '/static/admin/images/icon-delete.png">');

        $imgDelete.on('click', function(){
            $(this).parents('div.input-new-file').remove();
        });

        if(tipo == 'arquivo'){
            //Select Arquivo
            let $divSelect = $('<div class="col-3">');
            let $selectCategoria = $('<select class="form-control">');

            ['Manual','Guia','Catálogo','Folheto','Ficha técnica'].forEach(function(value){
                let $newOption = $('<option value="' + value + '">' + value + '</option>')
                $selectCategoria.append($newOption);
            });

            $divSelect.append($selectCategoria);

            $div.append($divSelect);
            //Fim

            //Select lista downloads
            let $divSelectL = $('<div class="col-3">');
            let $selectCategoriaL = $('<select class="form-control">');

            [1,0].forEach(function(value){
                let $newOption = $('<option value="' + value + '">' + (value==0?'Não listar':'Listar') + '</option>')
                $selectCategoriaL.append($newOption);
            });

            $divSelectL.append($selectCategoriaL);

            $div.append($divSelectL);
            //Fim
        }

        $divInput.append($newFileInput);
        $divDelete.append($imgDelete);
        $div.append($divInput);

        $div.append($divDelete);

        return $div;
    }

    $('div.img-arq-produto button').on('click', function(){
        let formato = $(this).parents('div.img-arq-produto').is('#img-outras')?'.jpg':'.pdf';
        let tipo = $(this).attr('tipo');
        let $newFileInput = criaInput(formato, tipo);
        let frmGroup = $(this).parents('div.img-arq-produto').find('div.form-group');

        limparFileInputsVazios();

        frmGroup.prepend($newFileInput);
        $newFileInput.find('input').trigger('click');
    });

    $('button#btn-form-go').on('click', function(){
        exibeAlerta(false);

        limparFileInputsVazios();

        let acao = $('input#acao-frm-produto').val();
        let nomeProduto = $('input#pro_nome').val().trim();
        let descricaoProduto = $('#summernote').summernote('code');

        if(nomeProduto.length==0){
            exibeAlerta('Digite um nome para o produto!');
            return;
        }

        if(descricaoProduto.length==0){
            exibeAlerta('Digite uma descrição para o produto!');
            return;
        }

        let formData = new FormData($('form').get(0));

        formData.delete('files');
        
        formData.append('pro_slug', $('#pro_slug').val());
        formData.append('pro_meta_title', $('#pro_meta_title').val().trim());
        formData.append('pro_descricao', descricaoProduto);

        //Dados para dimensionamento
        let dadosDimensionamentoObj = {},
            pm_min = $('#pm_min').val().trim().replace(',','.'),
            pm_max = $('#pm_max').val().trim().replace(',','.'),
            pa_min = $('#pa_min').val().trim().replace(',','.'),
            pa_max = $('#pa_max').val().trim().replace(',','.'),
            pma_min = $('#pma_min').val().trim().replace(',','.'),
            pma_max = $('#pma_max').val().trim().replace(',','.');

        if(pm_min.length!=0 && pm_max.length==0 || pm_max.length!=0 && pm_min.length==0){
            exibeAlerta('Erro dados dimensionamento pressão média!');
            return;
        }

        if(pa_min.length!=0 && pa_max.length==0 || pa_max.length!=0 && pa_min.length==0){
            exibeAlerta('Erro dados dimensionamento pressão alta');
            return;
        }

        if(pma_min.length!=0 && pma_max.length==0 || pma_max.length!=0 && pma_min.length==0){
            exibeAlerta('Erro dados dimensionamento pressão muito alta');
            return;
        }

        if(pm_min == '0' && pm_max == '0' || pm_min == '' && pm_max == ''){
            pm_min = null;
            pm_max = null;
        }

        if(pa_min == '0' && pa_max == '0' || pa_min == '' && pa_max == ''){
            pa_min = null;
            pa_max = null;
        }

        if(pma_min == '0' && pma_max == '0' || pma_min == '' && pma_max == ''){
            pma_min = null;
            pma_max = null;
        }

        dadosDimensionamentoObj = {
            pressao_media: {
                min: pm_min,
                max: pm_max
            },
            pressao_alta: {
                min: pa_min,
                max: pa_max
            },
            pressao_muito_alta: {
                min: pma_min,
                max: pma_max
            }
        }
        
        let pro_pressoes_dimensionamento = JSON.stringify(dadosDimensionamentoObj);

        formData.append('pro_pressoes_dimensionamento', pro_pressoes_dimensionamento);

        //Imagem principal
        let inputImgPrincipal = $('input#img_principal')[0];

        if(acao == 'cadastrar' && inputImgPrincipal.files.length!=1){
            exibeAlerta('Selecione um arquivo para a imagem principal!');
            return;
        }

        if(inputImgPrincipal.files.length==1){
            formData.append('img_principal', inputImgPrincipal.files[0]);
        }

        //Outras imagens do produto
        //Novas
        $('div#img-outras input[type="file"]').each(function(){
            formData.append('imagens[]', $(this)[0].files[0]);
        });

        //Excluir imagens exitentes selecionadas
        $('div.itens-cadastrados-imagens img.excluir').each(function(){
            formData.append('excluir_img[]', $(this).attr('img_id'));
        });

        //Arquivos
        //Novos
        let newFileId = 0;
        $('div#prod-arquivos div.input-new-file').each(function(){
            formData.append('arq_arquivo[' + newFileId + ']', $(this).find('input[type="file"]')[0].files[0]);
            formData.append('arq_tipo[' + newFileId + ']', $(this).find('select option:selected').eq(0).val());
            formData.append('arq_lista[' + newFileId + ']', $(this).find('select option:selected').eq(1).val());
            newFileId++;
        });

        //Excluir arquivos exitentes selecionados
        $('div.itens-cadastrados-arquivos tr.excluir').each(function(){
            formData.append('excluir_arquivos[]', $(this).attr('arq_id'));
        });

        //Editar o tipo dos arquivos
        $('div.itens-cadastrados-arquivos tbody tr:not(.excluir)').each(function(){
            let arq_id = $(this).attr('arq_id');
            let tipoArquivo = $(this).find('select option:selected').eq(0).val();
            let listarArquivo = $(this).find('select option:selected').eq(1).val();
            formData.append('editar_arquivos[' + arq_id + ']', tipoArquivo);
            formData.append('editar_arquivos_lista[' + arq_id + ']', listarArquivo);
        });

        //Produtos relacionados
        $('ul.produtos-relacionados li').each(function(){
            formData.append('produtos_relacionados[]', $(this).attr('pro_id'));
        });

        $.ajax({
            url: base_url + '/admin/produtos/' + acao,
            type: 'POST',
            dataType: 'json',
            processData: false,
            contentType: false,
            cache: false,
            timeout: 10 * 60 * 1000,
            data: formData,
            beforeSend: () => {
                wait();
            },
            error: (jqXHR, textStatus, errorThrown) => {
                exibeAlerta('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                stopWait();
            },
            success: (data, textStatus, jqXHR) => {
                if( data.status ){
                    window.location.href = base_url + '/admin/produtos';
                }else{
                    exibeAlerta(data.message);
                    stopWait();
                }
            }
        });

    });

});