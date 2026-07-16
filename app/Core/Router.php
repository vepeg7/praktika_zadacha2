<?php
namespace App\Core;

class Router {
    private $routes = [];

    function add($method, $path, $handler) {
        $this->routes[] = [$method, $path, $handler];
    }

    function run($method, $path) {
        foreach ($this->routes as $route) {
            list($m, $p, $handler) = $route;
            if ($m != $method) {
                continue;
            }
            $pattern = '#^' . preg_replace('#\{[a-z]+\}#i', '([a-z0-9_-]+)', $p) . '$#i';
            if (preg_match($pattern, $path, $found)) {
                array_shift($found);
                list($class, $action) = explode('@', $handler);
                $class = 'App\\Controllers\\' . $class;
                return call_user_func_array([new $class(), $action], $found);
            }
        }
        echo json_encode(['status' => 'error', 'msg' => 'route not found']);
    }
}
