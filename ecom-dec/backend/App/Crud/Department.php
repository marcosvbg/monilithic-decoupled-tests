<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Department as DepModel;

class Department {

    /**
     * 
     * @param string $query
     * @return \App\Model\Department[]
     */
    public static function getAll(string $query): array {

        $sql = "SELECT * FROM " . DepModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(DepModel::class, $sql);
    }

    /**
     * 
     * @return \App\Model\Department[]
     */
    public static function getIdsByName($name): array {

        $sql = "SELECT id FROM " . DepModel::$table . " WHERE name LIKE '" . $name . "%';";

        return (new Database())->fetchAll($sql);
    }

    /**
     * 
     * @param string $query
     * @return \App\Model\Department[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . DepModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(DepModel::class, $sql);
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query): int {

        $sql = "SELECT COUNT(*) FROM " . DepModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0);
    }

    /**
     * 
     * @param DepModel $deparment
     * @return string|false
     */
    public static function add(DepModel $deparment): string|false {

        $data = $deparment->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . DepModel::$table . " (name,active) "
                . "VALUES ( ?, b? )";

        return (new Database())->insert($sql, $values);
    }

    /**
     * 
     * @param DepModel $deparment
     * @return string|false
     */
    public static function update(DepModel $deparment): string|false {

        $data = $deparment->serialize();
        $id = $data['id'];
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);

        $keys[] = 'id';
        $values[] = $id;

        $sql = "UPDATE " . DepModel::$table
                . " SET name = ?, active = b? "
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values)->rowCount();
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . DepModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
