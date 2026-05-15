<?php
$host = '127.0.0.1';
$user = 'root';
$password = 'password';
$database = 'shopaholic';

$link = mysqli_connect(
    $host, 
    $user, 
    $password, 
    $database
);

$sql = <<<SQL
  DROP TABLE IF EXISTS users;
  CREATE TABLE users (
    id int(11) unsigned NOT NULL AUTO_INCREMENT,
    username varchar(100) NOT NULL,
    email varchar(100) NOT NULL,
    password varchar(255) NOT NULL,
    roles json,
    enabled boolean NOT NULL DEFAULT true,
    PRIMARY KEY (id)
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SQL;

if(mysqli_multi_query($link, $sql)){
    echo "Table created successfully.";
} else{
    echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
}

mysqli_close($link);
