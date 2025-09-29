<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Model\Department as DepModel;
use App\Crud\Department as DepCrud;
/**
 * Description of Departments
 *
 * @author mgalli
 */
class Departments {
    
    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $depCrud = new DepCrud();

        $filters = [];
        if ($id) {
            $filters[] = "ID = $id";
        }

        if (array_key_exists('name', $request->getQueryParams())) {
            $name = $request->getQueryParams()['name'];
            if (strlen($name))
                $filters[] = "name LIKE '%$name%'";
        }

        if (array_key_exists('active', $request->getQueryParams())) {
            $active = $request->getQueryParams()['active'];
            if (strlen($active))
                $filters[] = "active = " . (($active) ? '1' : '0');
        }

        $limit = '';
        if (array_key_exists('page', $request->getQueryParams())) {
            $page = $request->getQueryParams()['page'];
            $start = self::$pageItens * ($page - 1);
            $limit = " LIMIT $start," . self::$pageItens;
        }
        
        $limit = '';
        if (array_key_exists('limit', $request->getQueryParams())) {
            $limit = $request->getQueryParams()['limit'];
            $parts = explode(',', $limit);
            $limit = " LIMIT $parts[0]," . $parts[1];
        }

        $where = "";
        if (count($filters))
            $where = "WHERE " . implode(" AND ", $filters);

        $departments = $depCrud->getAll($where . $limit);
        if(!count($departments)){
            return json_encode(['msg' => 'Department not found!']);
        }
        
        $departments = array_map(function ($department) {
            return $department->serialize();
        }, $departments);

        return json_encode($departments);
    }

    public static function post(Request $request) {
        global $root;

        $depCrud = new DepCrud();

        $data = json_decode($request->getBody(), true);

        $department = new DepModel();

        $department->setId(0);
        $department->setName($data['name']);
        $department->setActive($data['active']);
        
        $id = $depCrud->add($department);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Department"]);
        }

        return json_encode(["msg" => "Department Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {
        global $root;

        $depCrud = new DepCrud();

        $data = json_decode($request->getBody(), true);

        $department = new DepModel();

        $department->setId($id);
        $department->setName($data['name']);
        $department->setActive($data['active']);
        
        $rows = $depCrud->update($department);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editing the Department"]);
        }

        return json_encode(["msg" => "Department Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $depCrud = new DepCrud();

        $rows = $depCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Department"]);
        }
        return json_encode(["msg" => "Department deleted successfuly!"]);
    }
}
