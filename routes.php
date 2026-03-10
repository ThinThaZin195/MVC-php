<?php
// $router->register([
//     '' => 'app/controllers/UserController.php',
//     'about' => 'app/controllers/AboutController.php',
//     'order' => 'app/controllers/OrderController.php',
//     'customer'=> 'app/controllers/CustomerController.php',
//     'name'=> 'app/controllers/NameController.php',
// ]);
$router->get('', 'PagesController@index');
$router->get('about', 'PagesController@about');
$router->get('order', 'PagesController@order');
$router->get('customer', 'PagesController@customer');
$router->post('name', 'PagesController@createUser');
$router->get('users', 'UserController@index');