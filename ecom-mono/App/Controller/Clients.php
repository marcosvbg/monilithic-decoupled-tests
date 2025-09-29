<?php

namespace App\Controller;

use App\Model\Client as ClientModel;
use App\Crud\Client as ClientCrud;
use Slim\Psr7\Request;
use App\Utils\View;

class Clients {
       
    private static int $pageItens = 150;
    
    public static function getHome(Request $request){
        
        $clientCrud = new ClientCrud();

        $filters = [];
        $args = [];
        if (array_key_exists('name', $request->getQueryParams())) {
            $name = $request->getQueryParams()['name'];
            if(strlen($name)) {
                $filters[] = "name LIKE ?";
                $args[] = "%$name%";
            }
        }

        if (array_key_exists('gender', $request->getQueryParams())) {
            $gender = $request->getQueryParams()['gender'];
            if(strlen($gender)) {
                $filters[] = "gender = ?";
                $args[] = "$gender";
            }
        }

        if (array_key_exists('phone', $request->getQueryParams())) {
            $phone = $request->getQueryParams()['phone'];
            if(strlen($phone)) {
                $filters[] = "phone = ?";
                $args[] = $phone;
            }
        }

        if (array_key_exists('email', $request->getQueryParams())) {
            $email = $request->getQueryParams()['email'];
            if(strlen($email)) {
                $filters[] = "email LIKE ?";
                $args[] = "$email%";
            }
        }

        if (array_key_exists('pwd', $request->getQueryParams())) {
            $pwd = $request->getQueryParams()['pwd'];
            if(strlen($pwd)) {
                $filters[] = "pwd = ?";
                $args[] = $pwd;
            }
        }

        if (array_key_exists('created_at', $request->getQueryParams())) {
            $cat = $request->getQueryParams()['created_at'];
            if(strlen($cat)) {
                $filters[] = "created_at = ?";
                $args[] = $cat;
            }
        }

        if (array_key_exists('active', $request->getQueryParams())) {
            $active = $request->getQueryParams()['active'];
            if(strlen($active)) {
                $filters[] = "active = ?";
                $args[] = (($active) ? '1' : '0');
            }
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
        
        $clients = $clientCrud->getAll($where . $limit, $args);
        $pages = ceil($clientCrud->count($where, $args) / self::$pageItens);

        return View::render("Client", [
                    'clients.table' => $clients,
                    'clients.pages' => $pages
        ]);
    }
    
    public static function getForm(int $id = 0){
        
        $client = new ClientModel();
        
        $client->setId(0);
        $client->setName('');
        $client->setGender('');
        $client->setPhone('');
        $client->setEmail('');
        $client->setPwd('');
        $client->setCreated_at(date('Y-m-d'));
        $client->setActive('');
        
        if($id){
            $clientCrud = new ClientCrud();
            $client = $clientCrud->getById($id)[0];
        }
        
        
        return View::render("forms/Client",[
            'client.form.action' => (($id) ? "/admin/clients/edit/$id" : "/admin/clients/insert" ),
            'client.form.data' => $client->serialize(),
        ]);
    }
    
    public static function insert(Request $request) {
        
        $clientCrud = new ClientCrud();
        
        $data = $request->getParsedBody();
        
        $client = new ClientModel();
        
        $client->setId(0);
        $client->setName($data['name']);
        $client->setGender($data['gender']);
        $client->setPhone($data['phone']);
        $client->setEmail($data['email']);
        $client->setPwd($data['pwd']);
        $client->setCreated_at($data['created_at']);
        $client->setActive($data['active']);
        
        $id = $clientCrud->add($client);
        
        if ($id == false) {
            return '<div class="alert alert-danger">Erro ao cadastrar o cliente</div>';
        }

        return '<div class="alert alert-success">Cliente '.$id.' cadastrado com sucesso</div>';
    }
    
    public static function edit(Request $request, int $id) {
        $clientCrud = new ClientCrud();
        
        $data = $request->getParsedBody();
        
        $client = new ClientModel();
        
        $client->setId($id);
        $client->setName($data['name']);
        $client->setGender($data['gender']);
        $client->setPhone($data['phone']);
        $client->setEmail($data['email']);
        $client->setPwd($data['pwd']);
        $client->setCreated_at($data['created_at']);
        $client->setActive($data['active']);
        
        $rows = $clientCrud->update($client);
        
        if (!$rows) {
            return '<div class="alert alert-danger">Erro ao alterar o cliente</div>';
        }

        return '<div class="alert alert-success">Cliente '.$id.' alterado com sucesso</div>';
    }
    
    public static function delete(int $id) {
        
        $clientCrud = new ClientCrud();
        
        $rows = $clientCrud->delete($id);
        
        if (!$rows) {
            return '<div class="alert alert-danger">Erro ao deletar o cliente</div>';
        }

        return '<div class="alert alert-success">Cliente '.$id.' deletado com sucesso</div>';
    }
    
}
