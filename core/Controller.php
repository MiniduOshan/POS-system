<?php

namespace Core;

class Controller {
    protected function view($view, $data = []) {
        extract($data);
        $viewPath = "app/Views/" . $view . ".php";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View $view not found");
        }
    }
}
