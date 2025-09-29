<?php

namespace App\Controller;

use App\Crud\Department as DepCrud;
use App\Model\Department as DepModel;
use App\Utils\View;

class Footer {
    
    public static function getView($param) {
        
        $about = self::getAbout();
        $departments = self::getDepartments();
        $contacts = self::getContacts();
        
        $footer = ['content' => $about . $departments . $contacts];
        return View::render('Market/Footer/Footer',[
            'footer' => $footer
        ]);
    }
    
    public static function getAbout() {
        return View::render('Market/Footer/About');
    }
    
    public static function getDepartments() {
        
        $depCrud = new DepCrud();
        
        $departments = $depCrud->getAll("LIMIT 5");
        
        $data = [];
        $i = 1;
        foreach ($departments as $department){
            $data['category' . $i ] = $department->getName();
            $i++;
            
        }
        
        return View::render('Market/Footer/Departments',[
            'footer' => $data
        ]);
    }
    
    public static function getContacts() {
        return View::render('Market/Footer/Contacts');
    }
}
