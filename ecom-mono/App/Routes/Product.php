<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Products;

global $app;

$app->get('/admin/products', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::getHome($request));
    return $response;
});

$app->get('/products/seller/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::getSeller($args['ID']));
    return $response;
});

$app->get('/admin/products/insert', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::getForm());
    return $response;
});

$app->post('/admin/products/insert', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::insert($request));
    return $response;
});

$app->get('/admin/products/edit/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::getForm($args['ID']));
    return $response;
});

$app->post('/admin/products/edit/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::edit($request, $args['ID']));
    return $response;
});

$app->delete('/admin/products/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Products::delete($args['ID']));
    return $response;
});
