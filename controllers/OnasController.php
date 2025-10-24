<?php

function showAbout($request) 
//po přechodu z index.php zde mohu vidět funkci showAbout, která přijímá dotazy a zobrazuje pole uživatelu nami zvolenymi
// zobrazHTML je funkce v souboru views.php (přejdi tam)
{
    $user = "Tom";
    zobrazHTML("about", [
        "user" => $user
    ]);
}