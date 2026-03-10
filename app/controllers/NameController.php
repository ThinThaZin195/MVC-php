<?php
echo "NameController is runing";

var_dump($_POST['name']);

App::get('database')->insert([
    'name' => $_POST['name']
], "users");
header("Location: /");
