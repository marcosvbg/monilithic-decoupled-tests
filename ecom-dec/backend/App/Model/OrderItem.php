<?php

namespace App\Model;

class OrderItem {
    
    public static string $table = 'order_items';
    private int $id;
    private int $order_id;
    private int $product_id;
    private int $quantity;
    private float $price;
    
    public function __construct() {
        
    }
    
    public function serialize() {
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'product_id' => $this->product_id,
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }

    public function getId(): int {
        return $this->id;
    }

    public function getOrder_id(): int {
        return $this->order_id;
    }

    public function getProduct_id(): int {
        return $this->product_id;
    }

    public function getQuantity(): int {
        return $this->quantity;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setOrder_id(int $order_id): void {
        $this->order_id = $order_id;
    }

    public function setProduct_id(int $product_id): void {
        $this->product_id = $product_id;
    }

    public function setQuantity(int $quantity): void {
        $this->quantity = $quantity;
    }

    public function setPrice(float $price): void {
        $this->price = $price;
    }
}
