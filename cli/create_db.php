<?php

$link = mysqli_connect("127.0.0.1", "root", "password");

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// $sql = "CREATE DATABASE shopaholic";
// if (mysqli_query($link, $sql)) {
//     echo "Database created successfully";
// } else {
//     echo "Error creating database: " . mysqli_error($link);
// }   


$sql = <<<EOT
   DROP SCHEMA IF EXISTS shopaholic;
   CREATE SCHEMA shopaholic CHARACTER
   SET utf8mb4
   COLLATE utf8mb4_unicode_ci;
EOT;

if (mysqli_multi_query($link, $sql)) { 
    echo "\nSCHEMA created successfully\n";
    } 
else { 
    echo "\nError creating SCHEMA: " . mysqli_error($link)."\n";
    }

mysqli_close($link);