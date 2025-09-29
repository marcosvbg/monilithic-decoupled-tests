<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Products;

global $app;

$app->get('/products', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Products::get($request));
    return $response;
});

$app->get('/products/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Products::get($request, $args['ID']));
    return $response;
});

$app->post('/products', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Products::post($request));
    return $response;
});

$app->put('/products/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Products::put($request, $args['ID']));
    return $response;
});

$app->delete('/products/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Products::delete($args['ID']));
    return $response;
});
