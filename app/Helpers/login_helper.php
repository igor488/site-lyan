<?php
if( !function_exists( 'isLoggedIn' ) ) {

    function isLoggedIn() {

        \App\Controllers\Admin\Admin::verificaIps();
        
        $session = \Config\Services::session();

        $user = $session->get('user');

        if(empty($user)){
            header('Location: '.base_url( '/admin' ));
            die;
        }

    }

}