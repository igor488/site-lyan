<?php

if(!function_exists('listaLinhas')){
    function listaLinhas(){
        return \App\Controllers\BaseController::listaLinhas();
    }
}

if(!function_exists('corrigeNomeLinhaMenu')){
    function corrigeNomeLinhaMenu($linha){
        return strtolower(str_replace(' ', '-', cleanSpecial($linha)));
    }
}