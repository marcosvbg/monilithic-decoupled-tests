<?php

namespace App\Crud;

use App\Utils\Database;
use App\Model\Department as DepModel;

class Department {

    /**
     * 
     * @return \App\Model\Department[]
     */
    public static function getAll($limit) : array {
        
        $sql = "SELECT * FROM " . DepModel::$table . " " . $limit . ";";
        
        return (new Database())->fetchObj(DepModel::class, $sql);
    }
    
    /**
     * 
     * @return \App\Model\Department[]
     */
    public static function getIdsByName($name) : array {
        
        $sql = "SELECT id FROM " . DepModel::$table . " WHERE name LIKE '" . $name . "%';";
        
        return (new Database())->fetchAll($sql);
    }
    
        /**
     * 
     * @param int $id
     * @return \App\Model\Deparment[]
     */
    public static function getById(int $id): array {

        $sql = "SELECT * FROM " . DepModel::$table . " WHERE id = " . $id . ";";

        return (new Database())->fetchObj(DepModel::class, $sql);
    }
}
