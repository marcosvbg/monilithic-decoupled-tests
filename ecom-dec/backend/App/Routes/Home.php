<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Home;

global $app;

$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Home::getHealth());
    return $response;
});

$app->get('/favicon.ico', function (Request $request, Response $response, $args) {
    global $root;
    $response->withHeader('Content-Type', 'image/x-icon')
            ->getBody()->write(file_get_contents($root . 'favicon.ico'));
    return $response;
});
