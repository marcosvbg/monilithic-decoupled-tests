<?php

namespace App\Utils;

use \Exception;

class View {

    public static function render(string $file, array $vars = []): string {
        global $view;
        $baseFolder = getenv('VIEW_FOLDER');

        if (!$baseFolder) {
            throw new Exception('VIEW_FOLDER environment variable is not set.');
        }

        // Build full path to view file
        $fullPath = getenv('VIEW_FOLDER') . DIRECTORY_SEPARATOR . $file . '.php';

        if (!file_exists($fullPath)) {
            throw new Exception("View file not found: $fullPath");
        }

        // Make $vars globally accessible as $view
        global $view;
        $view = $vars;

        // Start output buffering and include the file
        ob_start();
        include $fullPath;
        return ob_get_clean();
    }
}
