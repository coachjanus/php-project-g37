<?php
// echo "Welcome to the PHP application! This is the bootstrap file that initializes the application and sets up any necessary configurations.";

// echo $_SERVER['REQUEST_METHOD'];
// echo $_SERVER['REQUEST_URI'];

// switch ($_SERVER['REQUEST_URI']) {
//     case '/':
//         echo "Welcome to the home page!";
//         break;
//     case '/about':
//         echo "This is the about page.";
//         break;
//     case '/contact':
//         echo "This is the contact page.";
//         break;
//     default:
//         echo "404 Not Found";
//         break;
// }   
echo "<a href='/'>Home</a> | <a href='/about'>About</a> | <a href='/contact'>Contact</a>";

function uri() {
    return trim($_SERVER['REQUEST_URI'], '/');
}

// switch (uri()) {
//     case '/':
//         include_once 'Controllers/HomeController.php';
//         break;
//     case '/about':
//         include_once 'Controllers/AboutController.php';
//         break;
//     case '/contact':
//         include_once 'Controllers/ContactController.php';
//         break;
//     default:
//         echo "404 Not Found";
//         break;
// }   


// switch (uri()) {
//     case '':
//         include_once 'Controllers/HomeController.php';
//         break;
//     case 'about':
//         include_once 'Controllers/AboutController.php';
//         break;
//     case 'contact':
//         include_once 'Controllers/ContactController.php';
//         break;
//     default:
//         echo "404 Not Found";
//         break;
// }   

$routes = include dirname(__DIR__) . '/config/routes.php';
// $controllerName = $routes[uri()] ?? null;
// if ($controllerName) {
//     include_once "Controllers/{$controllerName}.php";
// } else {
//     echo "404 Not Found";
// }   

if (array_key_exists(uri(), $routes)) {
    include_once "Controllers/{$routes[uri()]}.php";
} else {
    echo "404 Not Found";
}