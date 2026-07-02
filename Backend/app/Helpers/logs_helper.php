<?php
if( !function_exists( 'addLog' ) )
{
    function addLog( $message )
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();

        $logsModel = new \App\Models\LogsModel;

        $user = $session->get( 'user' );
        $userAgent = $request->getUserAgent();

        $message[ 'log_id_usuario' ] = $user[ 'id' ];
        $message[ 'log_ip' ] = $request->getIPAddress();
        $message[ 'log_navegador' ] = $userAgent->getAgentString();

        $logsModel->save( $message );
    }   
}