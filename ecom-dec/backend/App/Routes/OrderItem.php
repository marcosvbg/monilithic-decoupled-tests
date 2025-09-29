<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\OrderItems;

global $app;

$app->get('/orderItem', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(OrderItems::get($request));
    return $response;
});

$app->get('/orderItem/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(OrderItems::get($request, $args['ID']));
    return $response;
});

$app->post('/orderItem', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(OrderItems::post($request));
    return $response;
});

$app->put('/orderItem/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(OrderItems::put($request, $args['ID']));
    return $response;
});

$app->delete('/orderItem/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(OrderItems::delete($args['ID']));
    return $response;
});

