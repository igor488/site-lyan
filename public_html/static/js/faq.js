(function() {
    return {
        init: function() {

            $('.faq-list-title').on('click', function(){
                $(this).parents('.faq-unit').find('.faq-list-text').slideToggle('medium');
            });

            $('.faq-list-title').eq(0).trigger('click');

        }
    }
})().init();