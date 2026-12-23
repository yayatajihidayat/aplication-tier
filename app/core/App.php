<?php
class App {
    private $controller = null;
    private $method = 'index';
    private $params = [];

    public function __construct() {
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        $url = $this->parseUrl();
        $segment = $url[0] ?? 'dashboard';
        $controllerName = $this->resolveControllerName($segment);

        if (class_exists($controllerName)) {
            $this->controller = new $controllerName();
            unset($url[0]);
        } else {
            $this->notFound("Controller tidak ditemukan: $controllerName");
            return;
        }

        $httpMethod = $_SERVER['REQUEST_METHOD'];

        switch ($httpMethod) {
            case 'GET':
                if (isset($url[1]) && is_numeric($url[1])) {
                    $this->method = 'show';
                    $this->params = [(int)$url[1]];
                } else {
                    $this->method = 'index';
                }
                break;

            case 'POST':
                $this->method = 'create';
                break;

            case 'PUT':
            case 'PATCH':
                if (isset($url[1]) && is_numeric($url[1])) {
                    $this->method = 'update';
                    $this->params = [(int)$url[1]];
                } else {
                    $this->methodNotAllowed("ID diperlukan pada URL untuk UPDATE");
                    return;
                }
                break;

            case 'DELETE':
                if (isset($url[1]) && is_numeric($url[1])) {
                    $this->method = 'delete';
                    $this->params = [(int)$url[1]];
                } else {
                    $this->methodNotAllowed("ID diperlukan pada URL untuk DELETE");
                    return;
                }
                break;

            default:
                $this->methodNotAllowed("HTTP Method $httpMethod tidak didukung");
                return;
        }

        if (method_exists($this->controller, $this->method)) {
            call_user_func_array([$this->controller, $this->method], $this->params);
        } else {
            $this->notFound("Method {$this->method} tidak ditemukan pada $controllerName");
        }
    }

    private function resolveControllerName(string $segment): string {
        // Konversi kebab-case / snake_case (misal barang-keluar -> BarangKeluarController)
        $parts = preg_split('/[-_]+/', strtolower($segment));
        $studly = implode('', array_map('ucfirst', $parts));
        return $studly . 'Controller';
    }

    private function parseUrl(): array {
        if (isset($_GET['url']) && trim($_GET['url']) !== '') {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }

        // Fallback apabila dijalankan via PHP built-in server (php -S) tanpa .htaccess
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
        if ($scriptDir !== '' && strpos($uriPath, $scriptDir) === 0) {
            $uriPath = substr($uriPath, strlen($scriptDir));
        }
        $uriPath = trim($uriPath, '/');
        if ($uriPath === '' || $uriPath === 'index.php') {
            return [];
        }
        return explode('/', filter_var($uriPath, FILTER_SANITIZE_URL));
    }

    private function notFound(string $message = "Resource tidak ditemukan"): void {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => $message]);
        exit();
    }

    private function methodNotAllowed(string $message = "Method tidak diizinkan"): void {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => $message]);
        exit();
    }
}
