<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Category as CatModel;

class Category {

    /**
     * 
     * @param string $query
     * @return \App\Model\Category[]
     */
    public static function getAll(string $query): array {

        $sql = "SELECT * FROM " . CatModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(CatModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return \App\Model\Category[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . CatModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(CatModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query): int {

        $sql = "SELECT COUNT(*) FROM " . CatModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0);
    }

    /**
     * 
     * @param CatModel $category
     * @return string|false
     */
    public static function add(CatModel $category): string|false {

        $data = $category->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . CatModel::$table . " (id_department,name,active) "
                . "VALUES ( ?, ?, b? )";

        return (new Database())->insert($sql, $values);
    }
    
        /**
     * 
     * @param CatModel $category
     * @return string|false
     */
    public static function update(CatModel $category): string|false {

        $data = $category->serialize();
        $id = $data['id'];
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        
        $keys[] = 'id';
        $values[] = $id;

        $sql = "UPDATE " . CatModel::$table
                . " SET id_department = ?, name = ?, active = b? "
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values)->rowCount();
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . CatModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
