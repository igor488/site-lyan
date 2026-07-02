(function(){
    return {

        init: function(){
            $('div.produtos .miniaturas img').on('click mouseenter', function(){
                let srcMiniatura = $(this).attr('src');
                $('#img-produto').attr('src',srcMiniatura);
            });
        }

    }
})().init();