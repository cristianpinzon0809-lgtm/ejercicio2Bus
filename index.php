<?php

use controller\BusController;
use view\VistaBus;

// spl_autoload_register(function (string $class) {
//     $path = str_replace("\\","/", $class).".php";
//     $path = 'src/'.$path;
//     require $path;
// });

$vista = new VistaBus();
$controller = new BusController($vista);

$controller->demostrar();
require_once __DIR__ . "/vendor/autoload.php";
