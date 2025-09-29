<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Clients;

global $app;

$app->get('/clients', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Clients::get($request));
    return $response;
});

$app->get('/clients/{id}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Clients::get($request, $args['id']));
    return $response;
});

$app->post('/clients', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Clients::post($request));
    return $response;
});

$app->put('/clients/{id}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Clients::put($request, $args['id']));
    return $response;
});

$app->delete('/clients/{id}', function (Request $request, Response $response, $args) {
    $response = $response->withHeader('Content-Type', 'application/json');
    $response->getBody()->write(Clients::delete($args['id']));
    return $response;
});
