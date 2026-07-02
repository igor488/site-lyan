$( document ).ready( function(){
    $( '#nome-linha' ).setFocus();

    $( 'input#nome-linha' ).on('blur', function(){
        $.ajax({
            type: 'GET',
            url: BASEURL+'/admin/linhas/slug',
            data: {
                name: $( 'input#nome-linha' ).val(),
                id: $('input[name="id"]').val()
            },
            cache: false,
            success: function( data ){
                if( data.status ){
                    $( 'input#slug-linha' ).val( data.message );
                }
            },
            error: function(){}
        });
    });

    $( '#btn-form-go' ).on( 'click',function( ev ){
        ev.preventDefault();

        var _id  = $( 'input[name="id"]' ).val();
        var _url = empty( _id ) ? 'cadastrar' : 'atualizar';

        var fd = new FormData( $( 'form' ).get( 0 ) ); 

        var fileIcone = $( 'input#icone-linha' )[0].files[0];

        fd.append( 'file', fileIcone );

       wait();

        $.ajax({
            type: 'POST',
            data: fd, 
            contentType: false,
            processData: false, 
            url: BASEURL+'/admin/linhas/'+_url,
            cache: false,
            success: function( data ){
                if( data.status ){
                    window.location.href=BASEURL+'/admin/linhas'
                }else{
                    alert( data.message );
                    stopWait();
                }
            },
            error: function( data ){
                alert( data.message );
                stopWait();
            }
        });
    });

    $( '#icone-linha' ).on( 'change', function( event ){
        var output = document.getElementById( 'image-preview' );

        output.src = URL.createObjectURL( event.target.files[ 0 ] );
        output.onload = function(){
            URL.revokeObjectURL( output.src );
        }
    });

});