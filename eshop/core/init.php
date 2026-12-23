<?php
const ROOT_DIR = __DIR__ . '/../';
const CORE_DIR = ROOT_DIR . 'core/';
const APP_DIR = ROOT_DIR . 'app/';
const ADMIN_DIR = APP_DIR . 'admin/';

set_include_path(get_include_path() . PATH_SEPARATOR . CORE_DIR . PATH_SEPARATOR . APP_DIR . PATH_SEPARATOR . ADMIN_DIR);
spl_autoload_register(function (string $class): void {
    $file = CORE_DIR . $class . '.class.php';
    if (is_file($file)) {
        require_once $file;
    }
});

const ERROR_LOG = ADMIN_DIR . 'error.log';
const ERROR_MSG = 'Срочно обратитесь к администратору! admin@email.info';
function errors_log($msg, $file, $line){
    $dt = date('d-m-Y H:i:s');
    $message = "$dt - $msg in $file:$line\n";
    error_log($message, 3, ERROR_LOG);
    echo ERROR_MSG;
}
function error_handler($no, $msg, $file, $line) {
    errors_log($msg, $file, $line);
}
set_error_handler('error_handler');
function exception_handler($e) {
    errors_log($e->getMessage(), $e->getFile(), $e->getLine());
}
set_exception_handler('exception_handler');

const DB = [
    'HOST' => '127.0.0.1',
    'USER' => 'root',
    'PASS' => '',
    'NAME' => 'eshop',
];

session_start();

Eshop::init(DB);

Basket::init();

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (str_starts_with($path, '/admin') && !Eshop::isAdmin()) {
    header('Location: /enter');
    exit;
}