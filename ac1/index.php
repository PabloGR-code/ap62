<?php

    require_once "perro.php";
    require_once "gato.php";

    $v1= new perro();
    $v1->hacerSonido();
    echo $v1->hacerSonido();
    echo "<br>";
    $v2= new gato();
    $v2->hacerSonido();
    echo $v2->hacerSonido();