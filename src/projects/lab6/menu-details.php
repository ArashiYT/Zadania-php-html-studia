<?php 
    if(!defined("APP_INIT")) {
        http_response_code(403);
        exit('Brak bezpośredniego dostępu.');
    }
        
    return define("MENU",[ "dlugopis"=> "4.99", "kubek"=> "14.99", "koszulka"=> "29.99"]);
?>
 
