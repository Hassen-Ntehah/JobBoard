<?php

namespace HassenNtehah\JobBoard\Controllers;

class BaseController {
    protected function render(string $view, array $data = []) {
        // Extract data to variables
        extract($data);
        
        // Define views path
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            // Buffer the output
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            // Render the layout and pass the content to it
            require __DIR__ . '/../Views/layout.php';
        } else {
            die("View $view not found!");
        }
    }
}
