<?php


$link = mysqli_connect("127.0.0.1", "root", "password", "shopaholic");

if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE `categories` (`id` INT(11) NOT NULL AUTO_INCREMENT , `name` VARCHAR(100) NOT NULL, `description` TEXT NOT NULL, PRIMARY KEY (`id`)) ENGINE = InnoDB;";

if (mysqli_query($link, $sql)) {
   echo "\nTable categories created successfully\n";
} else {
   echo "\nError creating SCHEMA: " . mysqli_error($link)."\n";
}

$sql = 'INSERT INTO categories (name, description)
VALUES ("Cats", "Able an hope of body. Any nay shyness article matters own removal nothing his forming. Gay own additions education satisfied the perpetual. If he cause manor happy. Without farther she exposed saw man led. Along on happy could cease green oh."),
("Dogs", "Without farther she exposed saw man led. Along on happy could cease green oh.")';

if(mysqli_multi_query($link, $sql)){
   echo "\nINSERT successfully\n";
}else{
   echo "\nERROR: Could not able to execute $sql. ".mysqli_error($link);
}

mysqli_close($link);