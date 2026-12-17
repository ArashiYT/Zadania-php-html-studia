<?php

    if(!isset($_POST['submit'])) header('Location: login.php');
    
    define('APP_INIT', true);
    require_once 'conection.php';

    