<?php
class PagesController
{
    public function index()
    {
        $users = App::get('database')->selectAll('users');

        view('index', ['users' => $users]);

        return 'This is the index page';
    }
    public function about()
    {
        echo "CONTROLLER FILE IS RUNNING About Page";
        view('about');
        return 'This is the about page';
    }
    public function order()
    {
        echo "Order Controller is running";

        view('order');
        return 'This is the order page';
    }
    public function customer()
    {
        view('index');
        return 'This is the customer page';
    }
    public function createUser()
    {
        echo "NameController is runing";

        var_dump($_POST['name']);

        App::get('database')->insert([
            'name' => $_POST['name']
        ], "users");
        header("Location: /");
    }
}
