<?php

namespace App\Controller;

class Home {
    
    static function getHealth() {
        return json_encode(["msg" => "Healthy"]);
    }
}
