<?php

namespace App\Controller;

use App\Model\Product as ProdModel;
use App\Crud\Product as ProdCrud;
use App\Crud\Department as DepCrud;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Utils\View;

class Products {

    private static int $pageItens = 50;

    public static function getHome(Request $request) {

        $prodCrud = new ProdCrud();
        $depCrud = new DepCrud();
        
        $filters = [];
        if (array_key_exists('name', $request->getQueryParams())) {
            $name = $request->getQueryParams()['name'];
            if(strlen($name)) $filters[] = "name LIKE '%$name%'";
        }

        if (array_key_exists('price', $request->getQueryParams())) {
            $price = $request->getQueryParams()['price'];
            if(strlen($price)) $filters[] = "price = '$price'";
        }

        if (array_key_exists('department', $request->getQueryParams())) {
            $department = $request->getQueryParams()['department'];
            if(strlen($department)) {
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
            if(strlen($cat)) $filters[] = "created_at = '$cat'";
        }

        if (array_key_exists('description', $request->getQueryParams())) {
            $desc = $request->getQueryParams()['description'];
            if(strlen($desc)) $filters[] = "description LIKE '%$desc%'";
        }

        if (array_key_exists('active', $request->getQueryParams())) {
            $active = $request->getQueryParams()['active'];
            if(strlen($active)) $filters[] = "active = " . (($active) ? '1' : '0');
        }

        $limit = '';
        if (array_key_exists('page', $request->getQueryParams())) {
            $page = $request->getQueryParams()['page'];
            $start = self::$pageItens * ($page - 1);
            $limit = " LIMIT $start," . self::$pageItens;
        } else {
            $limit = " LIMIT 0," . self::$pageItens;
        }

        $where = "";
        if (count($filters)) $where = "WHERE " . implode(" AND ", $filters);
        
        $products = $prodCrud->getAll($where . $limit);
        $pages = ceil($prodCrud->count($where) / self::$pageItens);
        
        $products = array_map(function($product){
            $deparment = (new DepCrud())->getById($product->getDepartment_id())[0];
            $array = $product->serialize();
            $array['department'] = $deparment->getName();
            return $array;  
            
        }, $products);

        return View::render("Product", [
                    'products.table' => $products,
                    'products.pages' => $pages
        ]);
    }

    public static function getSeller(int $id) {

        $prodCrud = new ProdCrud();

        $productArr = $prodCrud->getById($id);

        $product = null;
        if(is_array($productArr) && count($productArr)){
            $product = $productArr[0];
        }
        
        $content = View::render("Market/Product/Seller", ['product' => ["seller" => $product]]);

        return Market::getPage($content);
    }

    public static function getForm($id = 0) {
        
        $product = new ProdModel();
        
        $product->setId(0);
        $product->setDepartment_id(0);
        $product->setName('');
        $product->setPrice(0);
        $product->setCreated_at(date('Y-m-d'));
        $product->setActive('');
        $product->setDescription('');
        $product->setImage_url('');
        
        if($id){
           $prodCrud = new ProdCrud();
           $product = $prodCrud->getById($id)[0];
        }
        
        $departments = (new DepCrud)->getAll('');
        
        return View::render("forms/Product", [
            'product.form.action' => (($id) ? "/admin/products/edit/$id" : "/admin/products/insert" ),
            'product.form.data' => $product->serialize(),
            'product.form.departments' => $departments
        ]);
    }

    public static function insert(Request $request) {

        $prodCrud = new ProdCrud();

        $data = $request->getParsedBody();

        $product = new ProdModel();

        $product->setId(0);
        $product->setName($data['name']);
        $product->setDepartment_id($data['department_id']);
        $product->setPrice($data['price']);
        $product->setCreated_at($data['created_at']);
        $product->setActive((isset($data['active']) ? true : false));
        $product->setDescription($data['description']);
        $product->setImage_url($data['image_url']);

        
        $id = $prodCrud->add($product);

        if ($id == false) {
            return '<div class="alert alert-danger">Erro ao cadastrar o produto</div>';
        }

        return '<div class="alert alert-success">Produto '.$id.' cadastrado com sucesso</div>';
    }
    
    public static function edit(Request $request, $id = 0) {

        $prodCrud = new ProdCrud();

        $data = $request->getParsedBody();

        $product = new ProdModel();
   
        $product->setId($id);
        $product->setDepartment_id($data['department_id']);
        $product->setName($data['name']);
        $product->setPrice($data['price']);
        $product->setCreated_at($data['created_at']);
        $product->setActive((isset($data['active']) ? true : false));
        $product->setDescription($data['description']);
        $product->setImage_url($data['image_url']);
        
        $rows = $prodCrud->update($product);

        if (!$rows) {
            return '<div class="alert alert-danger">Erro ao alterar o produto</div>';
        }

        return '<div class="alert alert-success">Produto '.$id.' alterado com sucesso</div>';
    }
    
    public static function delete($id){
        
        $prodCrud = new ProdCrud();
        
        $rows = $prodCrud->delete($id);
        
        if(!$rows){
            return '<div class="alert alert-error">Erro ao deletar o produto !</div>';
        }
        return '<div class="alert alert-success">Produto Deletado com sucesso!</div>';
    }
}
