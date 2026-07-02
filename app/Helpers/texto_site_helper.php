<?php

if(!function_exists('textoSite')){
    function textoSite($key){
        return \App\Controllers\BaseController::textoSite($key);
    }
}

if(!function_exists('corrigeNomeArquivo')){
    function corrigeNomeArquivo($nome){
        $nome = str_replace('"', "''", $nome);
        $nome = str_replace(['|','<','>','*','?','/','\\',':'], '_', $nome);
        $nome = rtrim($nome, '.');
        $nome = ltrim($nome, ' - ');
        return $nome;
    }
}

if(!function_exists('cleanSpecial')){
    function cleanSpecial($string) {
        $utf8 = array(
            '/[áàâãªä]/u'   =>   'a',
            '/[ÁÀÂÃÄ]/u'    =>   'A',
            '/[ÍÌÎÏ]/u'     =>   'I',
            '/[íìîï]/u'     =>   'i',
            '/[éèêë]/u'     =>   'e',
            '/[ÉÈÊË]/u'     =>   'E',
            '/[óòôõºö]/u'   =>   'o',
            '/[ÓÒÔÕÖ]/u'    =>   'O',
            '/[úùûü]/u'     =>   'u',
            '/[ÚÙÛÜ]/u'     =>   'U',
            '/ç/'           =>   'c',
            '/Ç/'           =>   'C',
            '/ñ/'           =>   'n',
            '/Ñ/'           =>   'N',
            '/–/'           =>   '-', // UTF-8 hyphen to "normal" hyphen
            '/[’‘‹›‚]/u'    =>   ' ', // Literally a single quote
            '/[“”«»„]/u'    =>   ' ', // Double quote
            '/ /'           =>   ' ', // nonbreaking space (equiv. to 0x160)
        );

        return preg_replace(array_keys($utf8), array_values($utf8), $string);
    }
}