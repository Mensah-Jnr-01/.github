<?php

class App {
    protected $controller = 'HomeController';
    protected $method = 'index';
    protected $params = [];

    public function __construct() {
        session_start();

        $url = $this->parseUrl();

        // Default controller and method for root route
        if (empty($url)) {
            $this->controller = 'HomeController';
            $this->method = isset($_SESSION['user_id']) ? 'index' : 'welcome';
        } else {
            // Controller: Check if controller file exists
            $controllerName = ucfirst($url[0]) . 'Controller';
            $controllerFile = '../app/controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controller = $controllerName;
                require_once $controllerFile;
                $this->controller = new $controllerName;
                unset($url[0]);

                // Method: Check if method exists
                if (isset($url[1]) && method_exists($this->controller, $url[1])) {
                    $this->method = $url[1];
                    unset($url[1]);
                }

                $this->params = $url ? array_values($url) : [];

            } else {
                // Controller file not found
                http_response_code(404);
                exit("404 Not Found: Controller '$controllerName' not found.");
            }
        }

        // Finally, call the method
        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }
}
