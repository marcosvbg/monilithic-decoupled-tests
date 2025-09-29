<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Departments;

global $app;

$app->get('/departments', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Departments::get($request));
    return $response;
});

$app->get('/departments/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Departments::get($request, $args['ID']));
    return $response;
});

$app->post('/departments', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Departments::post($request));
    return $response;
});

$app->put('/departments/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Departments::put($request, $args['ID']));
    return $response;
});

$app->delete('/departments/{ID}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Departments::delete($args['ID']));
    return $response;
});
