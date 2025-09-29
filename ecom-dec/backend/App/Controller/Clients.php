<?php

namespace App\Controller;

use Slim\Psr7\Request;
use App\Utils\View;
use App\Crud\Client as ClientCrud;
use App\Model\Client as ClientModel;

class Clients {

    private static int $pageItens = 50;

    public static function get(Request $request, int $id = 0) {

        $clientCrud = new ClientCrud();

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
                $args[] = "$name%";
            }
        }

        if (array_key_exists('gender', $request->getQueryParams())) {
            $gender = $request->getQueryParams()['gender'];
            if (strlen($gender)) {
                $filters[] = "gender = ?";
                $args[] = "$gender";
            }
        }

        if (array_key_exists('phone', $request->getQueryParams())) {
            $phone = $request->getQueryParams()['phone'];
            if (strlen($phone)) {
                $filters[] = "phone = ?";
                $args[] = $phone;
            }
        }

        if (array_key_exists('email', $request->getQueryParams())) {
            $email = $request->getQueryParams()['email'];
            if (strlen($email)) {
                $filters[] = "email LIKE ?";
                $args[] = "%$email%";
            }
        }

        if (array_key_exists('created_at', $request->getQueryParams())) {
            $cat = $request->getQueryParams()['created_at'];
            if (strlen($cat)) {
                $filters[] = "created_at = ?";
                $args[] = $cat;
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

        $clients = $clientCrud->getAll($where . $limit, $args);
        $total = count($clients);
        if (!count($clients)) {
            return json_encode(['info' => ['total' => 0,'pages' => 0, 'msg' => 'Client not found!']]);
        }

        $pages = 0;
        if($pageSize){
            $pages = ceil($clientCrud->count($where, $args) / $pageSize);
        }
        
        $clients = array_map(function ($client) {
            return $client->serialize();
        }, $clients);

        return json_encode(['info' => ['total' => $total, 'pages' => $pages], 'data' => $clients]);
    }

    public static function post(Request $request) {
        global $root;

        $clientCrud = new ClientCrud();

        $data = json_decode($request->getBody(), true);

        $client = new ClientModel();

        $client->setId(0);
        $client->setName($data['name']);
        $client->setGender($data['gender']);
        $client->setPhone($data['phone']);
        $client->setEmail($data['email']);
        $client->setCreated_at($data['created_at']);
        $client->setActive($data['active']);
        $client->setPwd($data['pwd']);

        $id = $clientCrud->add($client);

        if ($id === false) {
            return json_encode(["error_msg" => "Error on inserting the Client"]);
        }

        return json_encode(["msg" => "Client Inserted!", "inserted_id" => $id]);
    }

    public static function put(Request $request, $id = 0) {

        $clientCrud = new ClientCrud();

        $data = json_decode($request->getBody(), true);

        $client = new ClientModel();

        $client->setId($id);
        $client->setName($data['name']);
        $client->setGender($data['gender']);
        $client->setPhone($data['phone']);
        $client->setEmail($data['email']);
        $client->setCreated_at($data['created_at']);
        $client->setActive($data['active']);
        $client->setPwd($data['pwd']);

        $rows = $clientCrud->update($client);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on editng the Client"]);
        }

        return json_encode(["msg" => "Client Edited!", "id" => $id]);
    }

    public static function delete($id) {

        $clientCrud = new ClientCrud();

        $rows = $clientCrud->delete($id);

        if (!$rows) {
            return json_encode(["error_msg" => "Error on deleting the Client"]);
        }
        return json_encode(["msg" => "Client deleted successfuly!"]);
    }
}
