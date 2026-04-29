<?php

$link = mysqli_connect("127.0.0.1", "root", "password", "shopaholic");

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS feedback(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(30) NOT NULL,
    last_name VARCHAR(30) NOT NULL,
    message TEXT NOT NULL,
    email VARCHAR(70) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


if (mysqli_query($link, $sql)) { 
    echo "\nTABLE created successfully\n";
    } 
else { 
    echo "\nError creating TABLE: " . mysqli_error($link)."\n";
    }

mysqli_close($link);