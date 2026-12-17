<?php
    if(!defined('APP_INIT')) die('Direct access not permitted');
    return $PDO = new PDO(
        'mysql:host=localhost;dbname=project',
        getenv('MYSQL_USER'),
        getenv('MYSQL_USER_PASSWORD')
    );
