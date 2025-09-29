<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Categories;

global $app;

$app->get('/categories/', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Categories::get($request));
    return $response;
});

$app->get('/categories/{ID}/', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Categories::get($request, $args['ID']));
    return $response;
});

$app->post('/categories/', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Categories::post($request));
    return $response;
});

$app->put('/categories/{ID}/', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Categories::put($request, $args['ID']));
    return $response;
});

$app->delete('/categories/{ID}/', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Categories::delete($args['ID']));
    return $response;
});
