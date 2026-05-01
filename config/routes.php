<?php

$router->get('', "App\Controllers\HomeController", 'index');
$router->get('about', "App\Controllers\AboutController", 'index');
$router->get('contact', "App\Controllers\ContactController", 'index');
$router->post('contact', "App\Controllers\ContactController", 'create');
$router->get('admin', "App\Controllers\Admin\Dashboard", 'index');  