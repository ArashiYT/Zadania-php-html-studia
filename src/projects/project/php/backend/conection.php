<?php
    if(!defined('APP_INIT')) die('Access denied!'); 
    $PDO = new PDO(
        'mysql:host=db;port=3306;dbname=project;charset=utf8mb4',
        getenv('DB_USER'),
        getenv('DB_PASS'),
       
    );
