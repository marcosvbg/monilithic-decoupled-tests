<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Order as OrderModel;

class Order {

    /**
     * 
     * @param string $query
     * @return \App\Model\Order[]
     */
    public static function getAll(string $query, array $args = []): array {

        $sql = "SELECT * FROM " . OrderModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(OrderModel::class, $sql, $args);
    }

    /**
     * 
     * @param string $query
     * @return \App\Model\Order[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . OrderModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(OrderModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query, array $args): int {

        $sql = "SELECT COUNT(*) FROM " . OrderModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0, $args);
    }

    /**
     * 
     * @param OrderModel $order
     * @return string|false
     */
    public static function add(OrderModel $order): string|false {

        $data = $order->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . OrderModel::$table . " (client_id,order_date,total,payed,shiped,expires_at) "
                . "VALUES ( ?, ?, ?, b?, b?, ? )";

        return (new Database())->insert($sql, $values);
    }
    
        /**
     * 
     * @param OrderModel $order
     * @return string|false
     */
    public static function update(OrderModel $order): string|false {

        $data = $order->serialize();
        $id = $data['id'];
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        
        $keys[] = 'id';
        $values[] = $id;

        $sql = "UPDATE " . OrderModel::$table
                . " SET client_id = ?, order_date = ?, total = ?, payed = b?, shiped = b?, expires_at = ? "
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values)->rowCount();
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . OrderModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
