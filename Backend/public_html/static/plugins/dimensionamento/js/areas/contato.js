async function openContato(addHist = true){
    $('main > div').css({'display': 'none'});
    $('#contato').css({'display': 'flex'});

    if(addHist){
        addHistory('openContato');
    }

    let contatos = await getCachedType('contatos');
    //$('#contato-body').html(contatos.html);
}