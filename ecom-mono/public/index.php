<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use App\Controller\Clients;
use App\Utils\View;

require __DIR__ . '/../vendor/autoload.php';

$root = dirname(__FILE__, 2) . DIRECTORY_SEPARATOR;

putenv("APP_FOLDER=" . $root . "App" . DIRECTORY_SEPARATOR);
putenv("CONTROLLER_FOLDER=" . getenv("APP_FOLDER") . "Controller" . DIRECTORY_SEPARATOR);
putenv("MODEL_FOLDER=" . getenv("APP_FOLDER") . "Model" . DIRECTORY_SEPARATOR);
putenv("ROUTES_FOLDER=" . getenv("APP_FOLDER") . "Routes" . DIRECTORY_SEPARATOR);
putenv("UTILS_FOLDER=" . getenv("APP_FOLDER") . "Utils" . DIRECTORY_SEPARATOR);
putenv("VIEW_FOLDER=" . getenv("APP_FOLDER") . "View" . DIRECTORY_SEPARATOR);

$app = AppFactory::create();

include getenv("ROUTES_FOLDER") . DIRECTORY_SEPARATOR . "Cart.php";
include getenv("ROUTES_FOLDER") . DIRECTORY_SEPARATOR . "Client.php";
include getenv("ROUTES_FOLDER") . DIRECTORY_SEPARATOR . "Home.php";
include getenv("ROUTES_FOLDER") . DIRECTORY_SEPARATOR . "Order.php";
include getenv("ROUTES_FOLDER") . DIRECTORY_SEPARATOR . "Product.php";

try {
    $app->run();
} catch (Exception $ex) {
    error_log($ex->getMessage() . $ex->getTraceAsString());
    http_response_code(500);
    echo View::render('Error/500'); 
}