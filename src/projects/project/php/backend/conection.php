<?php
    if(!defined('APP_INIT')) die('Access denied!');
    return $PDO = new PDO(
        'mysql:host=localhost;dbname=project',
        getenv('MYSQL_USER'),
        getenv('MYSQL_USER_PASSWORD')
    );
