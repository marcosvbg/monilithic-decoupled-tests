<?php

namespace App\Model;

class Order  {
    
    public static string $table = 'orders';
    private int $id;
    private int $client_id;
    private string $order_date;
    private float $total;
    private bool $payed;
    private bool $shiped;
    private string $expires_at;
    
    public function __construct() {
        
    }

    public function serialize(){
        return [
          "id" =>  $this->id,  
          "client_id" =>  $this->client_id,  
          "order_date" =>  $this->order_date,  
          "total" =>  $this->total,  
          "payed" =>  $this->payed,  
          "shiped" =>  $this->shiped,  
          "expires_at" =>  $this->expires_at,  
        ];
    }
    
    public function getId(): int {
        return $this->id;
    }

    public function getClient_id(): int {
        return $this->client_id;
    }

    public function getOrder_date(): string {
        return $this->order_date;
    }

    public function getTotal(): float {
        return $this->total;
    }

    public function getPayed(): bool {
        return $this->payed;
    }

    public function getShiped(): bool {
        return $this->shiped;
    }

    public function getExpires_at(): string {
        return $this->expires_at;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setClient_id(int $client_id): void {
        $this->client_id = $client_id;
    }

    public function setOrder_date(string $order_date): void {
        $this->order_date = $order_date;
    }

    public function setTotal(float $total): void {
        $this->total = $total;
    }

    public function setPayed(bool $payed): void {
        $this->payed = $payed;
    }

    public function setShiped(bool $shiped): void {
        $this->shiped = $shiped;
    }

    public function setExpires_at(string $expires_at): void {
        $this->expires_at = $expires_at;
    }

}
