<?php
// core/Controller.php

class Controller {
    public function model(string $model) {
        $modelPath = 'app/Models/' . $model . '.php';
        require_once $modelPath;
        return new $model();
    }

    public function view(string $view, array $data = [], string $layoutMode = 'auto') {
        $viewPath = 'app/Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            die('La vista no existe: ' . e($view));
        }

        extract($data);

        ob_start();
        require $viewPath;
        $content = ob_get_clean();

        if ($layoutMode === 'none') {
            echo $content;
            return;
        }

        if ($layoutMode === 'admin' || strpos($view, 'admin/') === 0) {
            require 'app/Views/admin/layout.php';
            return;
        }

        if (file_exists('app/Views/layout.php')) {
            require 'app/Views/layout.php';
        } else {
            echo $content;
        }
    }
}
