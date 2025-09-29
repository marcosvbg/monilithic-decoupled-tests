<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Clients;

global $app;

$app->get('/admin/clients', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::getHome($request));
    return $response;
});

$app->get('/admin/clients/insert', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::getForm());
    return $response;
});

$app->post('/admin/clients/insert', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::insert($request));
    return $response;
});

$app->get('/admin/clients/edit/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::getForm($args['ID']));
    return $response;
});

$app->post('/admin/clients/edit/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::edit($request, $args['ID']));
    return $response;
});

$app->delete('/admin/clients/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Clients::delete($args['ID']));
    return $response;
});
