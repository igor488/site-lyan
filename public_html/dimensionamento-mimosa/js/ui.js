$(document).ready(function(){

    //Botões home
    $('.btn-home').on('click', openHome);
    $('.btn-produtos').on('click', openLinhas);
    $('.btn-dimensionamento').on('click', openDimensionamento);
    $('.btn-contato').on('click', openContato);

    //Botão fechar
    $('.btn-fechar').on('click', () => {
        window.close();
    });

    //Botão tentar novamente e link atualizar
    $('#overlay-btn-tentar-novamente, #link-update-db').on('click', async function(event){
        event.preventDefault();
        await clearAllDataAndReload();
        $('#overlay-btn-tentar-novamente').css({'display': 'none'});
    });

    //Formulário autenticação
    $('#btn-entrar').on('click', () => {
        let nome = $('input#input-nome').val().trim();
        let email = $('input#input-email').val().trim();

        if(nome == ''){
            $('input#input-nome').focus();
            return;
        }

        if(email == '' || email.indexOf('@') == -1 || email.length < 5){
            $('input#input-email').focus();
            return;
        }

        setAuth(nome, email);

        $('#saudacao span').text(nome);
        $('#overlay-nome').css({'display': 'none'});
    });

    $('#btn-entrar-sem-nome').on('click', () => {
        setAuth(null, null);
        $('#saudacao span').text('');
        $('#overlay-nome').css({'display': 'none'});
    });

    $('#btn-close-overlay-nome').on('click', () => {
        let auth = getAuth();
        if(!auth){
            setAuth(null, null);
        }
        $('#overlay-nome').css({'display': 'none'});
    });

    $('#edit-name').on('click', () => {
        let auth = getAuth();
        $('#input-nome').val(auth.nome);
        $('#input-email').val(auth.email);
        $('#overlay-nome').css({'display': 'flex'});
        $('input#input-nome').focus();
    });

    //Abrir linha
    $('#produtos-body').on('click', '.linha, .btn-voltar-linha > button', async function(){
        let linha_id = $(this).attr('linha_id');
        await openLinha(linha_id);
    });

    //Abrir produto
    $('#produtos-body').on('click', '.linhas-produto', async function(){
        let pro_id = $(this).attr('pro_id');
        await openProduto(pro_id);
    });

    //Botão voltar
    $('header #go-back').on('click', function(){
        history.go(-1);
    });

    //Dimensionamento
    $('#dimensionamento-body input[type="radio"]').on('click', function(){
        setTimeout(() => {
            let first_input = $('#dimensionamento-body input[type="tel"]:first');
            setFocusEnd(first_input[0]);
        }, 50);
    });

    $('#dimensionamento-body .dim-linha').on('click', function(){
        setTimeout(() => {
            let input = $(this).find('input[type="tel"]');
            setFocusEnd(input[0]);
        }, 50);
    });

    $('#dimensionamento-body input[type="tel"]').on('keyup', function(){
        let number = $(this).val().replace(',','.');
        number = parseInt(number);
        if(isNaN(number) || number < 0){
            number = 0;
        } else if(number > 100){
            number = 100;
        }
        $(this).val(number);
        setFocusEnd($(this)[0]);
    });

    $('#dimensionamento-body input[type="tel"]').on('focus', function(){
        setFocusEnd($(this)[0]);
    });

    $('#dimensionamento-body button#btn-dim-calcular').on('click', async function(){
        await calcDimensionamento();
    });

    $('#dimensionamento-body #dim-resultado .dim-result').on('click', '.dim-res-produto', async function(){
        let pro_id = $(this).attr('pro_id');
        await openProduto(pro_id);
    });

    $('#dimensionamento-body #rowa-contato-dim').on('click', function(){
        let html = $('<div>');
        let auth = getAuth();
        html.append('<div class="dim-label">Nome</div>');
        html.append('<input id="dim-nome" class="form-control" type="text" value="' + (auth.nome || '') + '">');
        html.append('<div class="dim-label">E-mail</div>');
        html.append('<input id="dim-email" class="form-control" type="email" value="' + (auth.email || '') + '">');
        html.append('<div class="dim-label">Telefone</div>');
        html.append('<input id="dim-telefone" class="form-control" type="tel">');
        html.append('<div class="dim-btns"><button id="btn-dim-cancelar" class="btn btn-danger">Cancelar</button><button id="btn-dim-contato" class="btn btn-success">Enviar</button></div>');
        showModal('Quero que a Rowa entre em contato comigo!', html, false);
        setTimeout(() => {
            if(!auth.nome){
                setFocusEnd($('#modal #dim-nome')[0]);
            } else if(!auth.email){
                setFocusEnd($('#modal #dim-email')[0]);
            } else {
                setFocusEnd($('#modal #dim-telefone')[0]);
            }
        }, 100);
    });

    $('#dimensionamento-body #rowa-envio-dim').on('click', function(){
        let html = $('<div>');
        let auth = getAuth();
        html.append('<div class="dim-label">E-mail</div>');
        html.append('<input id="dim-email" class="form-control" type="email" value="' + (auth.email || '') + '">');
        html.append('<div class="dim-btns"><button id="btn-dim-cancelar" class="btn btn-danger">Cancelar</button><button id="btn-dim-enviar" class="btn btn-success">Enviar</button></div>');
        showModal('Enviar dimensionamento para meu email', html, false);
        setTimeout(() => {
            setFocusEnd($('#modal #dim-email')[0]);
        }, 100);
    });

    $('#modal').on('click', 'button#btn-dim-enviar', function(){
        sendDimensionamento();
    });

    $('#modal').on('click', 'button#btn-dim-contato', function(){
        sendDimContato();
    });

    $('#modal').on('click', 'button#btn-dim-cancelar', function(){
        $('#modal').modal('hide');
    });

    setTimeout(async () => {
        await updateCache();
    }, 100);

});