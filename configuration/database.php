<?php
function getPdo(): PDO
{
    $host = 'mysql';                                              
    $user = getenv('MYSQL_USER');                                
    $db   = getenv('MYSQL_DATABASE');                            
    $password = getenv('MYSQL_PASSWORD');                        

    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

    return new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}

