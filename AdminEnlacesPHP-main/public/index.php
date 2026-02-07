<?php
require __DIR__ . '/../framework/Database.php';
require __DIR__ . '/../framework/SessionManager.php';
require __DIR__ . '/../framework/Validator.php';
// Helpers (global functions)
require_once __DIR__ . '/../framework/helpers.php';

$db = new Database();
// Helper to access the Database instance from controllers and templates
if (!function_exists('db')) {
    function db()
    {
        global $db;
        return $db;
    }
}
// Render a template from resources/ and return the output (also echoes it)
if (!function_exists('view')) {
    function view($name, $data = [])
    {
        $file = __DIR__ . '/../resources/' . $name . '.php';

        if (!file_exists($file)) {
            http_response_code(500);
            echo "View not found: $file";
            exit;
        }

            // Convert associative arrays to objects for templates expecting -> access
            foreach ($data as $key => $value) {
                if (is_array($value)) {
                    // numeric array of associative arrays -> convert elements to objects
                    if (array_values($value) === $value) {
                        $allArrays = true;
                        foreach ($value as $item) {
                            if (!is_array($item)) { $allArrays = false; break; }
                        }
                        if ($allArrays) {
                            $data[$key] = array_map(function ($i) { return (object) $i; }, $value);
                        }
                    } else {
                        // associative array -> convert to object
                        $data[$key] = (object) $value;
                    }
                }
            }

            extract($data);

            // Expose flash `errors` and `old` to templates and populate $_POST for form helpers
            $errors = \Framework\SessionManager::getFlash('errors', []);
            // Normalize errors to a flat list of strings for templates
            $flatErrors = [];
            if (is_array($errors)) {
                foreach ($errors as $val) {
                    if (is_array($val)) {
                        foreach ($val as $m) {
                            $flatErrors[] = (string) $m;
                        }
                    } else {
                        $flatErrors[] = (string) $val;
                    }
                }
            }
            $errors = $flatErrors;

            $old = \Framework\SessionManager::getFlash('old', []);
            if (!empty($old) && is_array($old)) {
                // Only merge scalar values to avoid arrays being used in form fields
                foreach ($old as $k => $v) {
                    if (is_scalar($v) || $v === null) {
                        $_POST[$k] = (string) $v;
                    } else {
                        $_POST[$k] = '';
                    }
                }
            }

            ob_start();
            require $file;
            $output = ob_get_clean();
            echo $output;
            return $output;
    }
}

// Simple redirect helper
if (!function_exists('redirect')) {
    function redirect($path)
    {
        header('Location: ' . $path);
        exit;
    }
}
$routes = require __DIR__ . '/../routes/web.php';
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route = $routes[$requestUri] ?? null;
if ($route) {
    require __DIR__ . '/../' . $route;
} else {
    http_response_code(404);
    echo "404 Not Found";
}
