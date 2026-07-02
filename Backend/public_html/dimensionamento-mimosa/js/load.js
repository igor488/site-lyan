var initedScreen = false;

async function updateCache(){

    let online = false;

    if(isAllDataDownloaded()){
        initScreen(150);
    }
    
    //Pegar as hashes online
    try {
        remoteHashes = await getRemoteHashes().then((res) => res.json());
        console.log('Hashes recebidas');
        online = true;
    } catch (error) {
        online = false;
    }

    //Conferir hashes
    if(online){
        
        for(const type of rowa_types){
            if(remoteHashes.hashes[type]){              
                let newHash = remoteHashes.hashes[type];
                let localHash = getLocalHash(type);
                let cachedType = await hasCachedType(type);
                let last_update = remoteHashes['last_update'];
    
                if(!localHash || !cachedType || newHash != localHash){
                    $('#overlay').css({'display': 'block'});
                    $('#overlay img').css({'display': 'block'});
                    await updateType(type, newHash, last_update);
                }
            }
        }

        if(isAllDataDownloaded()){
            initScreen(400);
        } else {
            tryAgainScreen('Erro ao atualizar bancos de dados');
            console.error('Usuário online! Falha nos downloads! Exibir tentar novamente!');
        }

    } else {

        if(isAllDataDownloaded()){
            console.warn('Usuário offline! Dados ok!');
            initScreen(150);
        } else {
            tryAgainScreen('Erro ao atualizar bancos de dados<br>Verifique sua conexão com a internet e tente novamente');
            console.error('Usuário offline! Dados faltando! Exibir tentar novamente!');
        }

    }

};

function tryAgainScreen(msg){
    $('#overlay').css({'display': 'block'});
    $('#overlay .overlay-msg').text(msg);
    $('#overlay-btn-tentar-novamente').css({'display': 'block'});
}

function initScreen(timeOutOverlay = 100){
    
    /*
    if(initedScreen){
        return;
    }
    */
    
    initedScreen = true;

    console.warn('Liberar tela');

    //DB Version de produtos
    //let dbProdutosVersion = getLocalHash('produtos-date');
    //let date = new Date(dbProdutosVersion.split(' / ')[0]);
    $('#db-version span').html(
        'Versão do banco de dados de produtos: <b>'
        + getProdutosVersion() + '</b>'
        //'<br>' + date.getDay() + '/' + (date.getMonth() + 1) + '/' + date.getFullYear()
        //+ ' atualizado em ' + date.getHours() + ':' + date.getMinutes()
    );

    //Auth
    //userAuth(false);

    setTimeout(() => {
        $('body, html').css('background-color', '#fff');
        $('header, nav').css('display', 'flex');
        $('main').css('display', 'block');
        $('section#other-overlays').css('display', 'contents');
        
        //Exibir a home
        //openHome();
        openDimensionamento();

        $('#overlay').fadeOut(500);
    }, timeOutOverlay);
}

function userAuth(focus = true){
    let auth = getAuth();
    if(!auth){
        $('section#other-overlays').css({'display': 'contents'});
        $('#overlay-nome').css({'display': 'flex'});
        if(focus){
            setTimeout(() => {
                $('#input-nome').focus();
            }, 100);
        }
    } else {
        $('#saudacao span').text(auth.nome);
    }
}

//Navegação
window.onpopstate = function(event) {
    
    if(!event.state){
        return false;
    }

    let type = event.state.type;
    let id = event.state.id;

    if(!type){
        return;
    }

    if($('#modal').is(':visible')){
        let scrollTop = $('html').scrollTop();
        $('#modal').modal('hide');
        addHistory(type, id);
        setTimeout(() => {
            window.scrollTo(0, scrollTop);
        }, 10);
        return false;
    }

    switch (type) {
        case 'openHome': openHome(false); break;
        case 'openLinhas': openLinhas(false); break;
        case 'openLinha': openLinha(id, false); break;
        case 'openProduto': openProduto(id, false); break;
        case 'openContato': openContato(false); break;
        case 'openDimensionamento': openDimensionamento(false, false); break;
    }

};