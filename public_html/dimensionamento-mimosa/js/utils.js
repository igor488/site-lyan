const cacheName = 'Rowa';
const localHash = 'rowa-hash-';
const base_url = 'https://www.bombasrowa.com.br';
const url_app = base_url + '/app';
const hashs_url = url_app + '/hashes.json';
const rowa_types = ['contatos', 'produtos', 'imagens'];
const appVersion = 'v1.0';
var rowaCache;
var historyLastState = null;

const isIOS = (navigator.userAgent.match(/(iPhone|iPad|iPod|Macintosh|Mac\sOS)/ig) || [])[0] || false;

function getResponse(url){
    let headers = new Headers();
    headers.append('pragma', 'no-cache');
    headers.append('cache-control', 'no-cache');

    let init = {
        method: 'GET',
        headers: headers,
    };

    let request = new Request(url);

    return fetch(request, init)
        .then((res) => res)
        .catch(() => {
            throw new Error('Erro fetch.');
        });
}

async function getRemoteHashes(){
    return getResponse(hashs_url);
}

//Local storage
function setLocalHash(type, hash){
    localStorage.setItem(localHash + type, hash);
}

function getLocalHash(type){
    return localStorage.getItem(localHash + type);
}

function removeLocalHash(type){
    return localStorage.removeItem(localHash + type);
}

function setAuth(nome, email){
    let auth = { 'nome': nome, 'email': email };
    localStorage.setItem('auth', JSON.stringify(auth));

    //Info
    fetch(url_app + '/info', {
        method: 'POST',
        body: JSON.stringify({
            type: 'Login',
            name: nome,
            email: email
        })
    });

}

function getAuth(){
    let auth = localStorage.getItem('auth');
    return JSON.parse(auth) || {};
}

function getProdutosVersion(){
    let hashProdutos = getLocalHash('produtos');
    return hashProdutos.substring(hashProdutos.length-4);
}

//Cache storage
function openCache(){
    if(!rowaCache){
        rowaCache = caches.open(cacheName);
    }
    return rowaCache;
}

async function hasCachedType(type){
    return await openCache().then((cache) => cache.match(urlType(type))).then((res) => typeof(res) != 'undefined');
}

async function getCachedType(type){
    return await openCache().then((cache) => cache.match(urlType(type))).then((res) => res.json()).catch((err) => null);
}

//Verificação
function isAllDataDownloaded(){
    return (rowa_types.filter((type) => getLocalHash(type)).length == rowa_types.length);
}

async function clearAllDataAndReload(){
    for(const type of rowa_types){
        removeLocalHash(type);
        removeLocalHash(type + '-date');
    }
    await caches.delete(cacheName);
    location.reload(true);
}

function urlType(type){
    return url_app + '/' + type + '.json';
}

//Update types
async function updateType(type, newHash, hashDate){
    
    console.log('Atualizando ' + type);

    //Travar tela
    $('#overlay .overlay-msg').text('Atualizando banco de dados de ' + type + '...');

    await openCache().then(async (cache) => {
        await cache.add(urlType(type)).then(() => {
            setLocalHash(type, newHash);
            setLocalHash(type + '-date', hashDate + ' / ' + (new Date()).toJSON());
        }).catch((err) => {
            console.log('Erro ao atualizar ' + type);
        });
    });

}

//Modal
function showModal(title, body, showOk = true){
    let modal = $('#modal');
    modal.find('.modal-title').text(title);
    modal.find('.modal-body').html(body);
    modal.find('.modal-footer').css({'display' : (showOk ? 'flex' : 'none')});
    modal.find('.modal-alert').hide();
    modal.modal({
        backdrop: 'static'
    });
}

//Setfocus
function setFocusEnd(element){
    let oldType = element.type;
    let elementLength = element.value.length;
    element.focus();
    element.type = 'text';
    element.setSelectionRange(elementLength, elementLength);
    element.type = oldType;
}

//Navegação
function addHistory(type, id){
    let state = {
        type: type,
        id: id
    };

    history.pushState(state, '', location.href);

    //$('header #go-back').css({'display': 'block'});
}