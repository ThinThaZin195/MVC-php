<?php 
// require_once __DIR__ . '/Database.php';
// require_once __DIR__ . '/../app/models/QueryBuilder.php';

// $config = require __DIR__ . '/../config/database.php';


// $query = new QueryBuilder(Database::connect($config));
App::bind('config',require __DIR__ . '/../config/database.php');
App::bind('database',new QueryBuilder(Database::connect(App::get('config'))));