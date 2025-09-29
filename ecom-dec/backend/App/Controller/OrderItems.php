<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Model\OrderItem as OrderItemModel;
use App\Crud\OrderItem as OrderItemCrud;

class OrderItems {
    
    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $orderItemCrud = new OrderItemCrud();

        $filters = [];
        $args = [];
        if ($id) {
            $filters[] = "id = ? ";
            $args[] = $id;
        }

        if (array_key_exists('order_id', $request->getQueryParams())) {
            $orderId = $request->getQueryParams()['order_id'];
            if (strlen($orderId)) {
                $filters[] = "order_id = ?";
                $args[] = "$orderId";
            }
        }

        if (array_key_exists('product_id', $request->getQueryParams())) {
            $productId = $request->getQueryParams()['product_id'];
            if (strlen($productId)) {
                $filters[] = "product_id = ?";
                $args[] = $productId;
            }
        }

        if (array_key_exists('quantity', $request->getQueryParams())) {
            $quantity = $request->getQueryParams()['quantity'];
            if (strlen($quantity)) {
                $filters[] = "quantity = ?";
                $args[] = "$quantity";
            }
        }

        if (array_key_exists('price', $request->getQueryParams())) {
            $price = $request->getQueryParams()['price'];
            if (strlen($price)) {
                $filters[] = "price = ?";
                $args[] = $price;
            }
        }

        $limit = '';
        if (array_key_exists('limit', $request->getQueryParams())) {
            $limit = $request->getQueryParams()['limit'];
            $parts = explode(',', $limit);
            $limit = " LIMIT $parts[0]," . $parts[1];
        }

        $where = "";
        if (count($filters)) {
            $where = "WHERE " . implode(" AND ", $filters);
        }

        $orderItems = $orderItemCrud->getAll($where . $limit, $args);
        if (!count($orderItems)) {
            return json_encode(['msg' => 'Order Item not found!']);
        }

        $orderItems = array_map(function ($orderItem) {
            return $orderItem->serialize();
        }, $orderItems);

        return json_encode($orderItems);
    }

    public static function post(Request $request) {
        global $root;

        $orderItemCrud = new OrderItemCrud();

        $data = json_decode($request->getBody(), true);

        $orderItem = new OrderItemModel();

        $orderItem->setId(0);
        $orderItem->setOrder_id($data['order_id']);
        $orderItem->setProduct_id($data['product_id']);
        $orderItem->setQuantity($data['quantity']);
        $orderItem->setPrice($data['price']);
        

        $id = $orderItemCrud->add($orderItem);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Order Item"]);
        }

        return json_encode(["msg" => "Order Item Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {

        $orderItemCrud = new OrderItemCrud();

        $data = json_decode($request->getBody(), true);

        $orderItem = new OrderItemModel();

        $orderItem->setId($id);
        $orderItem->setOrder_id($data['order_id']);
        $orderItem->setProduct_id($data['product_id']);
        $orderItem->setQuantity($data['quantity']);
        $orderItem->setPrice($data['price']);

        $rows = $orderItemCrud->update($orderItem);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editng the Order Item"]);
        }

        return json_encode(["msg" => "Order Item Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $orderItemCrud = new OrderItemCrud();

        $rows = $orderItemCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Order Item"]);
        }
        return json_encode(["msg" => "Order Item deleted successfuly!"]);
    }
}
