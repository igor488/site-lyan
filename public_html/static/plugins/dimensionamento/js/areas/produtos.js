async function openLinhas(addHist = true){

    if(addHist){
        addHistory('openLinhas');
    }

    $('main > div').css({'display': 'none'});
    $('#produtos').css({'display': 'flex'});

    let jsonProdutos = await getCachedType('produtos');
    let imagens = (await getCachedType('imagens'))['linhas'];

    $('#produtos .title').html('Linhas de produtos Rowa');
    $('#produtos-body').html('');

    if(addHist){
        window.scrollTo(0, 0);
    }

    for(const grupo of jsonProdutos.linhas_grupos){

        let $grupo = $('<div>');
        let $linhas = $('<div class="linhas">');
        
        for(const linha of grupo.linhas){
            let $linha = $('<div class="linha" linha_id="' + linha.linha_id + '">');
            let iconeBase64 = imagens[linha.linha_icone];
            $linha.append('<img src="data:image/png;base64,' + iconeBase64 + '">');
            $linha.append('<div><b>' + linha.linha_nome + '</b><br><span>(' + linha.qtd_produtos  + ' produtos)</span></div>');
            $linhas.append($linha);
        }

        $grupo.append('<div class="nome-grupo">' + grupo.nome_grupo + '</div>');
        $grupo.append($linhas);
        
        $('#produtos-body').append($grupo);
    };

}

async function openLinha(linha_id, addHist = true){

    if(addHist){
        addHistory('openLinha', linha_id);
    }

    $('main > div').css({'display': 'none'});

    let jsonProdutos = await getCachedType('produtos');
    let imagens = (await getCachedType('imagens'))['produtos'];
    let linhaJson;

    for(const grupo of jsonProdutos.linhas_grupos){
        for(const linha of grupo.linhas){
            if(linha.linha_id == linha_id){
                linhaJson = linha;
                break;
            }
        }
        if(linhaJson){
            break;
        }
    };

    if(!linhaJson){
        return;
    }

    $('#produtos .title').html(linhaJson.linha_nome);
    $('#produtos-body').html('');

    if(addHist){
        window.scrollTo(0, 0);
    }

    let $produtos = $('<div class="linhas-produtos">');

    for(const produto of linhaJson.produtos){
        let $produto = $('<div class="card linhas-produto" pro_id="' + produto.pro_id + '">');
        let imgBase64 = imagens[produto.pro_imagem];
        $produto.append('<div class="card-header">' + produto.pro_nome + '</div>');
        $produto.append('<div class="card-body"><img src="data:image/png;base64,' + imgBase64 + '"></div>');
        $produtos.append($produto);
    }

    $('#produtos-body').append($produtos);

    $('#produtos').css({'display': 'flex'});

}

async function openProduto(pro_id, addHist = true){

    if(addHist){
        addHistory('openProduto', pro_id);
    }

    $('header #go-back').css({'display': 'block'});

    $('main > div').css({'display': 'none'});
    
    let imagens = (await getCachedType('imagens'))['produtos'];

    let produto = await getProduto(pro_id);
    
    let produtoJson = produto.produtoJson;
    let linhaJson = produto.linhaJson;

    if(!produtoJson || !linhaJson){
        return;
    }

    //Nome do produto
    $('#produtos .title').html(produtoJson.pro_nome);
    $('#produtos-body').html('');

    if(addHist){
        window.scrollTo(0, 0);
    }

    let $produto = $('<div>');
    let imgBase64 = imagens[produtoJson.pro_imagem];

    //Nome da linha
    $produto.append('<div class="prod-linha">' + linhaJson.linha_nome + '</div>');

    //Imagem
    $produto.append('<div class="prod-img"><img src="data:image/png;base64,' + imgBase64 + '"></div>');

    //Downloads
    let $downloads = $('<div class="prod-downloads">');
    $downloads.append('<h5>Downloads</h5><hr>');

    let $downloadsList = $('<div>');

    for(const download of produtoJson.downloads){
        let ext = download.nome.split('.');
        ext = ext[ext.length - 1].toLowerCase();
        $downloadsList.append(
                '<div class="prod-download-item">'
                    + '<a href="' + download.url + '" target="_blank"><img src="/static/plugins/dimensionamento/img/icones_arquivos/' + (ext == 'pdf' ? 'pdf' : 'outro') + '.png">' + download.nome + '</a>'
                    + '<div>' + download.tamanho + '</div>'
                + '</div>'
            );
    }

    $produto.append($downloads);
    $produto.append($downloadsList);

    //Botão whatsapp
    /*
    if(!isIOS){
        /$produto.append('<div class="btn-falar"><a class="btn" href="' + produtoJson.link_whatsapp + '" target="_blank">Quero falar com a ROWA sobre este produto</a></div>');
    }
    */

    //Descrição
    $produto.append('<div class="prod-descricao">' + produtoJson.pro_descricao + '</div>');

    //Vídeo
    if(produtoJson.pro_link_youtube){
        $produto.append('<div class="prod-video"><h5>Vídeo</h5><hr><div><iframe src="' + produtoJson.pro_link_youtube + '?showinfo=0' + (isIOS ? '&fs=0' : '') + '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" ' + (isIOS ? '' : 'allowfullscreen') + '></iframe></div></div>');
    }

    //Ver produto no site
    //$produto.append('<div class="btn-ver-prod-site"><a class="btn" href="' + produtoJson.link_site + '?utm_source=plugin-lojistas-dimensionamento" target="_blank">Ver produto no site da Rowa</a></div>');

    //Botão voltar linha
    //$produto.append('<div class="btn-voltar-linha"><button class="btn" linha_id="' + linhaJson.linha_id + '">Voltar para <b>' + linhaJson.linha_nome + '</b></button></div>');

    $('#produtos-body').append($produto);

    $('#produtos').css({'display': 'flex'});
}

async function getProduto(pro_id){
    let jsonProdutos = await getCachedType('produtos');
    let produtoJson;
    let linhaJson;

    for(const grupo of jsonProdutos.linhas_grupos){
        for(const linha of grupo.linhas){
            for(const produto of linha.produtos){
                if(produto.pro_id == pro_id){
                    produtoJson = produto;
                    linhaJson = linha;
                    break;
                }
            }
            if(produtoJson){
                break;
            }
        }
        if(produtoJson){
            break;
        }
    };

    return {
        linhaJson: linhaJson,
        produtoJson: produtoJson
    }
}