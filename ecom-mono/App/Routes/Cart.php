<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Cart;

global $app;

$app->get('/cart', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Cart::get());
    return $response;
});

$app->post('/cart/list', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Cart::getList($request));
    return $response;
});

$app->post('/cart', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Cart::post($request));
    return $response;
});
