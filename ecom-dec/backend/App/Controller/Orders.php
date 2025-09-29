<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Crud\Client as ClientCrud;
use App\Model\Order as OrderModel;
use App\Crud\Order as OrderCrud;

class Orders {
    
    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $orderCrud = new OrderCrud();
        $clientCrud = new ClientCrud();
        
        $filters = [];
        $args = [];
        if ($id) {
            $filters[] = "id = ? ";
            $args[] = $id;
        }

        if (array_key_exists('client_id', $request->getQueryParams())) {
            $orderId = $request->getQueryParams()['client_id'];
            if (strlen($orderId)) {
                $filters[] = "client_id = ?";
                $args[] = "$orderId";
            }
        }
        
        if (array_key_exists('client', $request->getQueryParams())) {
            $client = $request->getQueryParams()['client'];
            if (strlen($client)) {
                $result = $clientCrud->getIdsByName($client);
                
                if(is_array($result)){
                    
                    $cliIds = array_map(function($item){
                        return $item['id'];
                    }, $result);
                    
                    $filters[] = "client_id IN ('" . implode("','", $cliIds) . "')";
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
        $pageSize = 0;
        if (array_key_exists('limit', $request->getQueryParams())) {
            $limit = $request->getQueryParams()['limit'];
            $parts = explode(',', $limit);
            $limit = " LIMIT $parts[0]," . $parts[1];
            $pageSize = (int)$parts[1];
        }

        $where = "";
        if (count($filters)) {
            $where = "WHERE " . implode(" AND ", $filters);
        }

        $orders = $orderCrud->getAll($where . $limit, $args);
        $total = count($orders);
        if (!count($orders)) {
            return json_encode(['info' => ['total' => 0,'pages' => 0, 'msg' => 'Order not found!']]);
        }
        
        $pages = 0;
        if($pageSize){
            $pages = ceil($orderCrud->count($where, $args) / $pageSize);
        }

        $orders = array_map(function ($order) {
            $client = (new ClientCrud())->getById($order->getClient_id())[0];
            $array = $order->serialize();
            $array['client'] = $client->getName();
            return $array;
        }, $orders);

        return json_encode(['info' => ['total' => $total, 'pages' => $pages], 'data' => $orders]);
    }

    public static function post(Request $request) {
        global $root;

        $orderCrud = new OrderCrud();

        $data = json_decode($request->getBody(), true);

        $order = new OrderModel();

        $order->setId(0);
        $order->setClient_id($data['client_id']);
        $order->setOrder_date($data['order_date']);
        $order->setTotal($data['total']);
        $order->setPayed($data['payed']);
        $order->setShiped($data['shiped']);
        $order->setExpires_at($data['expires_at']);

        $id = $orderCrud->add($order);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Order"]);
        }
        
        return json_encode(["msg" => "Order Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {

        $orderCrud = new OrderCrud();

        $data = json_decode($request->getBody(), true);

        $order = new OrderModel();

        $order->setId($id);
        $order->setClient_id($data['client_id']);
        $order->setOrder_date($data['order_date']);
        $order->setTotal($data['total']);
        $order->setPayed($data['payed']);
        $order->setShiped($data['shiped']);
        $order->setExpires_at($data['expires_at']);

        $rows = $orderCrud->update($order);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editng the Order"]);
        }

        return json_encode(["msg" => "Order Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $orderCrud = new OrderCrud();

        $rows = $orderCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Order"]);
        }
        return json_encode(["msg" => "Order deleted successfuly!"]);
    }
}
