<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Crud\Order as OrderCrud;
use App\Model\Order as OrderModel;
use App\Crud\Client as ClientCrud;
use App\Crud\OrderItem as OrderItemCrud;
use App\Utils\View;

class Orders {

    private static int $pageItens = 200;
    
    public static function getHome(Request $request) {

        $orderCrud = new OrderCrud();
        $clientCrud = new ClientCrud();
        
        $filters = [];
        $args = [];
        
        if (array_key_exists('client', $request->getQueryParams())) {
            $client = $request->getQueryParams()['client'];
            if (strlen($client)) {
                
                $result = $clientCrud->getIdsByName($client);
                
                if(is_array($result)){
                    
                    $clientIds = array_map(function($item){
                        return $item['id'];
                    }, $result);
                    
                    $filters[] = "client_id IN ('" . implode("','", $clientIds) . "')";
                }
            }
        }

        if (array_key_exists('order_date', $request->getQueryParams())) {
            $orderDate = $request->getQueryParams()['order_date'];
            if (strlen($orderDate)) {
                $filters[] = "order_date = ?";
                $args[] = "$orderDate";
            }
        }

        if (array_key_exists('total', $request->getQueryParams())) {
            $total = $request->getQueryParams()['total'];
            if (strlen($total)) {
                $filters[] = "total = ?";
                $args[] = $total;
            }
        }

        if (array_key_exists('payed', $request->getQueryParams())) {
            $payed = $request->getQueryParams()['payed'];
            if (strlen($payed)) {
                $filters[] = "payed = ?";
                $args[] = "$payed";
            }
        }

        if (array_key_exists('shiped', $request->getQueryParams())) {
            $shiped = $request->getQueryParams()['shiped'];
            if (strlen($shiped)) {
                $filters[] = "shiped = ?";
                $args[] = $shiped;
            }
        }

        if (array_key_exists('expires_at', $request->getQueryParams())) {
            $expires_at = $request->getQueryParams()['expires_at'];
            if (strlen($expires_at)) {
                $filters[] = "expires_at = ?";
                $args[] = (($expires_at) ? '1' : '0');
            }
        }

        $limit = '';
        if (array_key_exists('page', $request->getQueryParams())) {
            $page = $request->getQueryParams()['page'];
            $start = self::$pageItens * ($page - 1);
            $limit = " LIMIT $start," . self::$pageItens;
        } else {
            $limit = " LIMIT 0," . self::$pageItens;
        }

        $where = "";
        if (count($filters)) {
            $where = "WHERE " . implode(" AND ", $filters);
        }

        $orders = $orderCrud->getAll($where . $limit, $args);
        $pages = ceil($orderCrud->count($where, $args) / self::$pageItens);
        
        $orders = array_map(function($order){
            $client = (new ClientCrud())->getById($order->getClient_id())[0];
            $array = $order->serialize();
            $array['client'] = $client->getName();
            return $array;
            
        }, $orders);
        
        return View::render('Order', [
                    "orders.table" => $orders,
                    "orders.pages" => $pages
        ]);
    }

    public static function payed(int $id){
        
        $orderCrud = new OrderCrud();
        
        $order = $orderCrud->getById($id)[0];
        
        $order->setPayed(true);
        
        $rows = $orderCrud->update($order);
        
        if (!$rows) {
            return '<div class="alert alert-danger">Error on order update</div>';
        }

        return '<div class="alert alert-success">Order marked as payed</div>';
        
    }
    
    public static function shiped(int $id){
        
        $orderCrud = new OrderCrud();
        
        $order = $orderCrud->getById($id)[0];
        
        $order->setShiped(true);
        
        $rows = $orderCrud->update($order);
        
        if (!$rows) {
            return '<div class="alert alert-danger">Error on order update</div>';
        }

        return '<div class="alert alert-success">Order marked as shiped</div>';
        
    }
    
    public static function delete($id){
        
        $orderCrud = new OrderCrud();
        $orderItemCrud = new OrderItemCrud();
        
        $rows = $orderItemCrud->deleteByOrderId($id);
        if(!$rows){
            return '<div class="alert alert-error">Error on order delete</div>';
        }
        
        $rows = $orderCrud->delete($id);
        if(!$rows){
            return '<div class="alert alert-error">Error on order delete</div>';
        }
        return '<div class="alert alert-success">Order deleted successfully!</div>';
    }
    
    public static function getForm($method, $id = 0) {
        
        $order = new OrderModel();
        
        $order->setId(0);
        $order->setClient_id(0);
        $order->setOrder_date(date('Y-m-d'));
        $order->setExpires_at(date('Y-m-d H:i:s', strtotime('+48 hours')));
        $order->setPayed(false);
        $order->setShiped(false);
        $order->setTotal(0);
        
        if($id){
           $orderCrud = new OrderCrud();
           $order = $orderCrud->getById($id)[0];
        }
        
        return View::render("forms/Order", [
                    'order.form.method' => $method,
                    'order.form' => $order
        ]);
    }
}
