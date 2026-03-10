<?php


class UserController
{
    public function index()
    {
        $users = App::get('database')->selectAll('users');

        view('index', ['users' => $users]);

        return 'This is the UserController-Index page';
    }
}
