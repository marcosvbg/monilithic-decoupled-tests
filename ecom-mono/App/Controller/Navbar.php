<?php

namespace App\Controller;

use App\Crud\Department as DepCrud;
use App\Model\Department as DepModel;
use App\Utils\View;

class Navbar {
    
    public static function getView(){
        
        $depCrud = new DepCrud();
        
        $departments = $depCrud->getAll("LIMIT 12");
        
        $data = [];
        $i = 1;
        foreach ($departments as $department){
            $data['category' . $i ] = $department->getName();
            $i++;
            
        }
        
        return View::render('Market/Navbar', ['navbar' => $data]);
    }
}
