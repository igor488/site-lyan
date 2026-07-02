function openHome(addHist = true){

    if(!isIOS){
        $('.btn-home-hidden').css({'display': 'block'});
    }

    $('main > div').css({'display': 'none'});
    $('#home').css({'display': 'flex'});

    if(addHist){
        addHistory('openHome');
    }

    $('header #go-back').css({'display': 'none'});
}