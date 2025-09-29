<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Orders;

global $app;

$app->get('/orders', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Orders::get($request));
    return $response;
});

$app->get('/orders/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Orders::get($request, $args['ID']));
    return $response;
});

$app->post('/orders', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Orders::post($request));
    return $response;
});

$app->put('/orders/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Orders::put($request, $args['ID']));
    return $response;
});

$app->delete('/orders/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Orders::delete($args['ID']));
    return $response;
});

