<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Product as ProdModel;

class Product {

    /**
     * 
     * @param string $query
     * @return \App\Model\Product[]
     */
    public static function getAll(string $query, array $args = []): array {

        $sql = "SELECT * FROM " . ProdModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(ProdModel::class, $sql, $args);
    }

    /**
     * 
     * @param string $query
     * @return \App\Model\Product[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . ProdModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(ProdModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query,array $args): int {

        $sql = "SELECT COUNT(*) FROM " . ProdModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0, $args);
    }

    /**
     * 
     * @param ProdModel $product
     * @return string|false
     */
    public static function add(ProdModel $product): string|false {

        $data = $product->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . ProdModel::$table . " (department_id,name,price,created_at,active,description,image_url) "
                . "VALUES ( ?, ?, ?, ?, b?, ?, ?)";

        return (new Database())->insert($sql, $values);
    }
    
        /**
     * 
     * @param ProdModel $product
     * @return string|false
     */
    public static function update(ProdModel $product): string|false {

        $data = $product->serialize();
        $id = $data['id'];
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        
        $keys[] = 'id';
        $values[] = $id;

        $sql = "UPDATE " . ProdModel::$table
                . " SET department_id = ?, name = ?, price = ? , created_at = ?, active = b?, description = ?, image_url = ? "
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values)->rowCount();
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . ProdModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
