<?php

namespace App\Controller;

use App\Utils\View;
use App\Controller\Market;
use App\Crud\Product as ProdCrud;

class Home {

    public static function getHome() {

        $carousel = self::getCarousel();
        $cards = self::getCards();

        $content = $carousel . $cards;

        return Market::getPage($content);
    }

    private static function getCarousel() {
        
        $prodCrud = new ProdCrud();

        $products = $prodCrud->getAll("WHERE active = 1");
        
        return View::render("Market/Home/Carousel", [
            'carrousel' => $products
        ]);
    }

    private static function getCards() {

        $prodCrud = new ProdCrud();

        $products = $prodCrud->getAll("LIMIT 3");
        return View::render("Market/Home/Cards",[
            'cards' => $products
        ]);
    }
}
