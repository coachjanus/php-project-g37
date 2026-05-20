<?php

$router->get('', "App\Controllers\HomeController", 'index');
$router->get('about', "App\Controllers\AboutController", 'index');
$router->get('contact', "App\Controllers\ContactController", 'index');
$router->post('contact', "App\Controllers\ContactController", 'create');
$router->get('catalog', "App\Controllers\CatalogController", 'index');

$router->get('cart', "App\Controllers\CartController", 'index');
$router->post('api/checkout', "App\Controllers\CartController", 'checkout');

// auth
$router->get('auth/register', "App\Controllers\RegisterController", 'index');
$router->post('auth/register', "App\Controllers\RegisterController", 'signup');
$router->get('auth/login', "App\Controllers\LoginController", 'index');
$router->post('auth/login', "App\Controllers\LoginController", 'signin');
$router->get('auth/logout', "App\Controllers\LoginController", 'logout');
$router->get('auth/profile', "App\Controllers\ProfileController", 'index');

// api
$router->get('api/categories', "App\Controllers\API\CategoryService", 'index');
$router->get('api/products', "App\Controllers\API\ProductService", 'index');


// admin
$router->get('admin', "App\Controllers\Admin\Dashboard", 'index');  

$router->get('admin/brands', "App\Controllers\Admin\BrandController", 'index');
$router->get('admin/brands/create', "App\Controllers\Admin\BrandController", 'create');
$router->post('admin/brands/store', "App\Controllers\Admin\BrandController", 'store');
$router->get('admin/brands/edit/{id}', "App\Controllers\Admin\BrandController", 'edit');
$router->get('admin/brands/show/{id}', "App\Controllers\Admin\BrandController", 'show');
$router->post('admin/brands/update', "App\Controllers\Admin\BrandController", 'update');
$router->post('admin/brands/destroy/{id}', "App\Controllers\Admin\BrandController", 'destroy');

$router->get('admin/categories', "App\Controllers\Admin\CategoryController", 'index');
$router->get('admin/categories/create', "App\Controllers\Admin\CategoryController", 'create');
$router->post('admin/categories/store', "App\Controllers\Admin\CategoryController", 'store');
$router->get('admin/categories/edit/{id}', "App\Controllers\Admin\CategoryController", 'edit');
$router->get('admin/categories/show/{id}', "App\Controllers\Admin\CategoryController", 'show');
$router->post('admin/categories/update', "App\Controllers\Admin\CategoryController", 'update');
$router->post('admin/categories/destroy/{id}', "App\Controllers\Admin\CategoryController", 'destroy'); 


$router->get('admin/sections', "App\Controllers\Admin\SectionController", 'index');
$router->get('admin/sections/create', "App\Controllers\Admin\SectionController", 'create');
$router->post('admin/sections/store', "App\Controllers\Admin\SectionController", 'store');
$router->get('admin/sections/edit/{id}', "App\Controllers\Admin\SectionController", 'edit');
$router->get('admin/sections/show/{id}', "App\Controllers\Admin\SectionController", 'show');
$router->post('admin/sections/update', "App\Controllers\Admin\SectionController", 'update');
$router->post('admin/sections/destroy/{id}', "App\Controllers\Admin\SectionController", 'destroy'); 


$router->get('admin/badges', "App\Controllers\Admin\BadgeController", 'index');
$router->get('admin/badges/create', "App\Controllers\Admin\BadgeController", 'create');
$router->post('admin/badges/store', "App\Controllers\Admin\BadgeController", 'store');
$router->get('admin/badges/edit/{id}', "App\Controllers\Admin\BadgeController", 'edit');
$router->get('admin/badges/show/{id}', "App\Controllers\Admin\BadgeController", 'show');
$router->post('admin/badges/update', "App\Controllers\Admin\BadgeController", 'update');
$router->post('admin/badges/destroy/{id}', "App\Controllers\Admin\BadgeController", 'destroy'); 

$router->get('admin/products', "App\Controllers\Admin\ProductController", 'index');
$router->get('admin/products/create', "App\Controllers\Admin\ProductController", 'create');
$router->post('admin/products/store', "App\Controllers\Admin\ProductController", 'store');
$router->get('admin/products/edit/{id}', "App\Controllers\Admin\ProductController", 'edit');
$router->get('admin/products/show/{id}', "App\Controllers\Admin\ProductController", 'show');
$router->post('admin/products/update', "App\Controllers\Admin\ProductController", 'update');
$router->post('admin/products/destroy/{id}', "App\Controllers\Admin\ProductController", 'destroy'); 