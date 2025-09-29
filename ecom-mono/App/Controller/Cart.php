<?php

namespace App\Controller;

use App\Crud\Product as ProdCrud;
use App\Crud\Order as OrderCrud;
use App\Crud\OrderItem as OrderItemCrud;
use App\Model\Order as OrderModel;
use App\Model\OrderItem as OrderItemModel;
use Slim\Psr7\Request;
use App\Utils\View;

class Cart {

    public static function get() {
        return View::render("Market/Cart/Cart");
    }

    public static function getList(Request $request) {

        $ordersList = json_decode($request->getBody(), true)['orders'];

        if (!count($ordersList))
            return "";

        $prodCrud = new ProdCrud();

        $content = "";
        foreach ($ordersList as $idx => $orderList) {

            if (!is_array($orderList))
                continue;
            if (count($orderList) != 6)
                continue;
            if ($orderList[2] == 0)
                continue;
            if ($orderList[3] <= 0)
                continue;

            $item['orderlist_id'] = $orderList[0];
            $item['order_id'] = $orderList[1];
            $item['product_id'] = $orderList[2];
            $item['quantity'] = (int) $orderList[3];
            $product = $prodCrud->getById($item['product_id']);

            if (!is_array($product))
                continue;
            $product = $product[0];

            $item['product_name'] = $product->getName();
            $item['unit_price'] = $product->getPrice();
            $item['price'] = $product->getPrice() * $item['quantity'];
            $item['idx'] = $idx;

            $content .= View::render('Market/Cart/Item', [
                'cart.item' => $item
            ]);
        }

        return $content;
    }

    public static function post(Request $request) {

        $data = json_decode($request->getBody(), true);
        $ordersList = $data['orders'];
        $clientId = $data['clientId'];
        
        if (!count($ordersList))
            return json_encode(['success' => false, "msg" => "Nenhum produto selecionado!"]);

        $orderCrud = new OrderCrud();
        $orderItemCrud = new OrderItemCrud();
        
        $total = 0;
        $orderItems = [];
        foreach ($ordersList as $key => $orderList) {
            $orderItem = new OrderItemModel();
            $orderItem->setId(0);
            $orderItem->setProduct_id((int) $orderList[2]);
            $orderItem->setQuantity((int) $orderList[3]);
            $orderItem->setPrice((float) $orderList[4] * (int) $orderList[3]);
            $orderItems[] = $orderItem;
            
            $total += (float) $orderItem->getPrice();
        }
        
        $order = new OrderModel();
        $order->setId(0);
        $order->setOrder_date(date('Y-m-d h:i:s'));
        $order->setClient_id($clientId);
        $order->setPayed(false);
        $order->setShiped(false);
        $order->setTotal($total);
        $order->setExpires_at(date('Y-m-d H:i:s', strtotime('+48 hours')));
        $id = $orderCrud->add($order);
        $order->setId($id);
        
        foreach ($orderItems as $orderItem) {
            $orderItem->setOrder_id($order->getId());
            $orderItemCrud->add($orderItem);
        }
        
        return json_encode(['success' => true, "msg" => "Pedido inserido com sucesso!"]);
    }
}
