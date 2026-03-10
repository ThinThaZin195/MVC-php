<?php
function view($name, $data = [])
{
    $getData = extract($data);



    return  require __DIR__ . '/../app/views/' . $name . '.view.php';
};
