<?php

namespace App\Controller;

use App\Controller\Navbar;
use App\Utils\View;

class Market {
    
    public static function getPage($content) {
        
        $navbar = Navbar::getView();
        $footer = Footer::getView('');
        
        $body = $navbar . $content . $footer;
        
        return View::render("Page", ['body' => $body]);
    }
}
