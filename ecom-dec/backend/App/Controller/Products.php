<?php

namespace App\Controller;

use App\Model\Product as ProdModel;
use App\Crud\Product as ProdCrud;
use App\Crud\Department as DepCrud;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Utils\View;

class Products {

    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $prodCrud = new ProdCrud();
        $depCrud = new DepCrud();

        $filters = [];
        $args = [];
        if ($id) {
            $filters[] = "ID = ?";
            $args[] = $id;
        }

        if (array_key_exists('name', $request->getQueryParams())) {
            $name = $request->getQueryParams()['name'];
            if (strlen($name)) {
                $filters[] = "name LIKE ?";
                $args[] = "%$name%";
            }
        }

        if (array_key_exists('price', $request->getQueryParams())) {
            $price = $request->getQueryParams()['price'];
            if (strlen($price)) {
                $filters[] = "price = ?";
                $args[] = "$price";
            }
        }

        if (array_key_exists('department_id', $request->getQueryParams())) {
            $did = $request->getQueryParams()['department_id'];
            if (strlen($did)) {
                $filters[] = "department_id = ?";
                $args[] = "$did";
            }
        }
        
        if (array_key_exists('department', $request->getQueryParams())) {
            $department = $request->getQueryParams()['department'];
            if (strlen($department)) {
                $result = $depCrud->getIdsByName($department);
                
                if(is_array($result)){
                    
                    $depIds = array_map(function($item){
                        return $item['id'];
                    }, $result);
                    
                    $filters[] = "department_id IN ('" . implode("','", $depIds) . "')";
                }
            }
        }

        if (array_key_exists('created_at', $request->getQueryParams())) {
            $cat = $request->getQueryParams()['created_at'];
            if (strlen($cat)) {
                $filters[] = "created_at = ?";
                $args[] = "$cat";
            }
        }

        if (array_key_exists('description', $request->getQueryParams())) {
            $desc = $request->getQueryParams()['description'];
            if (strlen($desc)) {
                $filters[] = "description LIKE ?";
                $args[] = "%$desc%";
            }
        }

        if (array_key_exists('active', $request->getQueryParams())) {
            $active = $request->getQueryParams()['active'];
            if (strlen($active)) {
                $filters[] = "active = ?";
                $args[] = (($active) ? '1' : '0');
            }
        }

        $limit = '';
        $pageSize = 0;
        if (array_key_exists('limit', $request->getQueryParams())) {
            $limit = $request->getQueryParams()['limit'];
            $parts = explode(',', $limit);
            $limit = " LIMIT $parts[0]," . $parts[1];
            $pageSize = (int)$parts[1];
        }

        $where = "";
        if (count($filters)) {
            $where = "WHERE " . implode(" AND ", $filters);
        }

        $products = $prodCrud->getAll($where . $limit, $args);
        $total = count($products);
        if (!count($products)) {
            return json_encode(['info' => ['total' => 0,'pages' => 0, 'msg' => 'Product not found!']]);
        }
        
        $pages = 0;
        if($pageSize){
            $pages = ceil($prodCrud->count($where, $args) / $pageSize);
        }
        
        $products = array_map(function ($product) {
            $deparment = (new DepCrud())->getById($product->getDepartment_id())[0];
            $array = $product->serialize();
            $array['department'] = $deparment->getName();
            return $array; 
        }, $products);

        return json_encode(['info' => ['total' => $total, 'pages' => $pages], 'data' => $products]);
    }

    public static function post(Request $request) {
        global $root;

        $prodCrud = new ProdCrud();

        $data = json_decode($request->getBody(), true);

        $product = new ProdModel();

        $product->setId(0);
        $product->setDepartment_id($data['department_id']);
        $product->setName($data['name']);
        $product->setPrice($data['price']);
        $product->setCreated_at($data['created_at']);
        $product->setActive($data['active']);
        $product->setDescription($data['description']);
        $product->setImage_url($data['image_url']);

        $id = $prodCrud->add($product);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Product"]);
        }

        return json_encode(["msg" => "Product Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {
        global $root;

        $prodCrud = new ProdCrud();

        $data = json_decode($request->getBody(), true);

        $product = new ProdModel();

        $product->setId($id);
        $product->setDepartment_id($data['department_id']);
        $product->setName($data['name']);
        $product->setPrice($data['price']);
        $product->setCreated_at($data['created_at']);
        $product->setActive($data['active']);
        $product->setDescription($data['description']);
        $product->setImage_url($data['image_url']);

        $rows = $prodCrud->update($product);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editing the Product"]);
        }

        return json_encode(["msg" => "Product Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $prodCrud = new ProdCrud();

        $rows = $prodCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Product"]);
        }
        return json_encode(["msg" => "Product deleted successfuly!"]);
    }
}
