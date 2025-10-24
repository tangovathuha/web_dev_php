<?php 

$routes = 
[
    "onas",
    "rezervace",
];

require "controllers/OnasController.php";
require "controllers/TestController.php";
require "views.php";

$URL = $_SERVER['REQUEST_URI'];
$routes = [                 //přidám cestu a jaká funkce se díky tomu zavolá a tu funkci musím vytvořit
"/onas" => "showAbout",     // o nas je to klic a hodnota je showabout nachazejici se v ONasController.php (přejdi tam)
"/rezervace" => "showReservation",
"/tom" => "showTom",
"/test" => "showTest", 
];

/* POSTUP:
1. zaregistruji novou URL
2. vytvořím pro ní funkci typicky v HTML
3. mám funkci, která mi to vytahuje ze složky views podle názvu php souborů 
*/


$request = [
    "requested_url" => $_SERVER['REQUEST_URI'],
    "post" => $_POST,
    "get" => $_GET,
];


if(array_key_exists($request['requested_url'], $routes))
{
    $callback = $routes[$request['requested_url']];
    $callback($request);
} else{
    zobrazHTML("error");
}

/* 
1. podívám se, jestli zadaná adresa existuje v poli $routes 
2. pokud ano, najdu si podle toho klíče callback (funkce, která se bude zpět volat) 
3. zavolám a předám request
4. když se to nepovede, zobrazí se error.php */