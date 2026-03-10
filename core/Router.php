<?php
class Router
{
    protected $routes = [
        "GET" => [],
        "POST" => []
    ];
    public static function load($filename)
    {
        $router = new Router();
        require $filename;
        return $router;
    }
    public function register($routes)
    {
        $this->routes = $routes;
    }
    public function direct($uri, $method)
    {
        if (array_key_exists($uri, $this->routes[$method])) {
            $explosion = explode('@', $this->routes[$method][$uri]);
            $this->callAction($explosion[0], $explosion[1]);
        }
    }
    public function get($uri, $controller)
    {
        $this->routes['GET'][$uri] = $controller;
    }
    public function post($uri, $controller)
    {
        $this->routes['POST'][$uri] = $controller;
    }
    public function callAction($class, $method)
    {
        $class = new $class;
        var_dump($class->$method());
    }
}
