<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Model\Category as CatModel;
use App\Crud\Category as CatCrud;
/**
 * Description of Category
 *
 * @author mgalli
 */
class Categories {
    
    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $catCrud = new CatCrud();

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
        
        if (array_key_exists('limit', $request->getQueryParams())) {
            $limit = $request->getQueryParams()['limit'];
            $limit = " LIMIT $limit";
        }

        $where = "";
        if (count($filters))
            $where = "WHERE " . implode(" AND ", $filters);

        $categorys = $catCrud->getAll($where . $limit);
        if(!count($categorys)){
            return json_encode(['msg' => 'Category not found!']);
        }
        
        $categorys = array_map(function ($category) {
            return $category->serialize();
        }, $categorys);

        return json_encode($categorys);
    }

    public static function post(Request $request) {
        global $root;

        $catCrud = new CatCrud();

        $data = json_decode($request->getBody(), true);

        $category = new CatModel();

        $category->setId(0);
        $category->setId_department($data['id_department']);
        $category->setName($data['name']);
        $category->setActive($data['active']);
        
        $id = $catCrud->add($category);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Category"]);
        }

        return json_encode(["msg" => "Category Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {
        global $root;

        $catCrud = new CatCrud();

        $data = json_decode($request->getBody(), true);

        $category = new CatModel();

        $category->setId($id);
        $category->setId_department($data['id_department']);
        $category->setName($data['name']);
        $category->setActive($data['active']);
        
        $rows = $catCrud->update($category);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editing the Category"]);
        }

        return json_encode(["msg" => "Category Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $catCrud = new CatCrud();

        $rows = $catCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Category"]);
        }
        return json_encode(["msg" => "Category deleted successfuly!"]);
    }
}
