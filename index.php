<?php

use Controller\ControllerCita;
use View\VistaCita; 

spl_autoload_register(function(string $class) {
$rutaArchivo = str_replace("\\", "/", $class). '.php';
$rutaArchivo = 'src/' . $rutaArchivo;
require $rutaArchivo;
});

$vista = new VistaCita();
$controller = new ControllerCita($vista);

$controller -> demostrar();  