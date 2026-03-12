<?php

$user = 'root';
$password = 'root';
$db = 'test_db';
$host = 'db';
$port = '3306'; // 8889

$dsn = 'mysql:host='.$host.';dbname='.$db.';port='.$port;
$pdo = new PDO($dsn, $user, $password);
