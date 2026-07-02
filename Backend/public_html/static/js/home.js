(function(){
    return {

        init: function(){
            this.bindRedimensiona();
        },

        bindRedimensiona: function(){
            const redimensionaMenu = function(){
                if($(window).width() > 992){
                    $('.dropdown-toggle').removeAttr('data-toggle');
                } else {
                    $('.dropdown-toggle').attr('data-toggle','dropdown');
                }
            }

            $(document).ready(redimensionaMenu);
            $(window).resize(redimensionaMenu);
        }

    }
})().init();