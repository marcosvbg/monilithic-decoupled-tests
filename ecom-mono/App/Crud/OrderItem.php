<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\OrderItem as OrderItemModel;

class OrderItem {

    /**
     * 
     * @param string $query
     * @return \App\Model\OrderItem[]
     */
    public static function getAll(string $query): array {

        $sql = "SELECT * FROM " . OrderItemModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(OrderItemModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return \App\Model\OrderItem[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . OrderItemModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(OrderItemModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query): int {

        $sql = "SELECT COUNT(*) FROM " . OrderItemModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0);
    }

    /**
     * 
     * @param OrderItemModel OrderItem
     * @return string|false
     */
    public static function add(OrderItemModel $orderitem): int|false {

        $data = $orderitem->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . OrderItemModel::$table . " (order_id, product_id, quantity, price) "
                . "VALUES ( ?, ?, ?, ? )";

        return (new Database())->insert($sql, $values);
    }
    
        /**
     * 
     * @param OrderItemModel $orderItem
     * @return string|false
     */
    public static function update(OrderItemModel $orderItem): string|false {

        $data = $orderItem->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "UPDATE " . OrderItemModel::$table
                . "SET order_id = ?, product_id = ? , quantity = ?, price = ?"
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function deleteByOrderId(int $id): int {

        $sql = "DELETE FROM " . OrderItemModel::$table . " WHERE order_id =" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
    
    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . OrderItemModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
