<?php


require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/models/Livro.php';

function dd($dump){
    echo "<pre>";
    var_dump($dump);
    echo "</pre>";
    die();
}


function e($value){
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}






