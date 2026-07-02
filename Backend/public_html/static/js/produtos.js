(function(){
    return {

        init: function(){

            //Seleciona a linha
            let regexS = /\?linha=([a-z0-9\-]+)/,
                regex = new RegExp(regexS),
                id = regex.exec(location.href);
                
            if(id != null){
                let $linha = $('#' + id[1]);

                $('html').animate({
                    scrollTop: $linha.offset().top - 100
                }, 1250);
            }
               
        }
        
    }
})().init();