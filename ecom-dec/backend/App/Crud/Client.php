<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Client as ClientModel;

class Client {

    /**
     * 
     * @param string $query
     * @return \App\Model\Client[]
     */
    public static function getAll(string $query, array $args): array {

        $sql = "SELECT * FROM " . ClientModel::$table . " " . $query . ";";

        return (new Database())->fetchObj(ClientModel::class, $sql, $args);
    }

    /**
     * 
     * @param int $id
     * @return \App\Model\Client[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . ClientModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(ClientModel::class, $sql);
    }

    /**
     * 
     * @return \App\Model\Client[]
     */
    public static function getIdsByName($name): array {

        $sql = "SELECT id FROM " . ClientModel::$table . " WHERE name LIKE '" . $name . "%';";

        return (new Database())->fetchAll($sql);
    }
    
    /**
     * 
     * @param string $query
     * @return int
     */
    public static function count(string $query, array $args): int {

        $sql = "SELECT COUNT(*) FROM " . ClientModel::$table . " " . $query . ";";

        return (new Database())->fetchColumn($sql, 0, $args);
    }

    /**
     * 
     * @param ClientModel $client
     * @return string|false
     */
    public static function add(ClientModel $client): string|false {

        $data = $client->serialize();
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        $count = count($data);

        $sql = "INSERT INTO " . ClientModel::$table ." (name,gender,phone,email,created_at,active,pwd) "
                . "VALUES ( ?, ?, ?, ?, ?, b?, ? )";

        return (new Database())->insert($sql, $values);
    }
    
        /**
     * 
     * @param ClientModel $client
     * @return string|false
     */
    public static function update(ClientModel $client): string|false {

        $data = $client->serialize();
        $id = $data['id'];
        unset($data['id']);

        $keys = array_keys($data);
        $values = array_values($data);
        
        $keys[] = 'id';
        $values[] = $id;

        $sql = "UPDATE " . ClientModel::$table
                . " SET name = ?, gender = ? , phone = ?, email = ?, created_at = ?, active = b?, pwd = ? "
                . "WHERE id = ?;";

        return (new Database())->query($sql, $values)->rowCount();
    }

    /**
     * 
     * @param string $query
     * @return int
     */
    public static function delete(int $id): int {

        $sql = "DELETE FROM " . ClientModel::$table . " WHERE id=" . $id . ";";

        return (new Database())->query($sql)->rowCount();
    }
}
