(function () {
    return {

        init: function () {

            $('.lista-downloads').css({ 'display': 'none' }).css({ 'height': 'auto', 'overflow': 'auto' });

            $('.titulo-downloads').on('click', function () {

                $(this).parent('.row').find('.lista-downloads').slideToggle('medium', function () {
                    if ($(this).is(':visible')){
                        $(this).css('display', 'flex');
                    }
                });

            });

            $('.titulo-downloads').eq(0).trigger('click');
            
        }

    }
})().init();