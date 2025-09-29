<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controller\Orders;

global $app;

$app->get('/admin/orders', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Orders::getHome($request));
    return $response;
});

$app->post('/admin/orders/payed/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Orders::payed($args['ID']));
    return $response;
});

$app->post('/admin/orders/shiped/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Orders::shiped($args['ID']));
    return $response;
});

$app->delete('/admin/orders/{ID}', function (Request $request, Response $response, $args) {
    $response->getBody()->write(Orders::delete($args['ID']));
    return $response;
});
