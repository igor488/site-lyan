(function(){
    return {

        init: function(){
            $('form.busca').on('submit', this.onSubmit);
            $('form.busca input[type="search"]').on('focus', this.onInputFocus);
            $('form.busca input[type="search"]').on('blur', this.onInputBlur);
        },

        onSubmit: function(event){

            let $input = $(this).find('input[type="search"]');

            let q = $input.val().trim();

            if(q.length === 0){
                event.preventDefault();
                $input.focus();
            }

        },

        onInputFocus: function(event){
            let $input = $(this);
            let initialWidth = $input.css('width');
            $input.attr('initial-width',initialWidth);
            $input.animate({'width': '300px'}, 450);
        },

        onInputBlur: function(event){
            let $input = $(this);
            let initialWidth = $input.attr('initial-width');
            $input.animate({'width': initialWidth}, 350);
        }
    }
})().init();