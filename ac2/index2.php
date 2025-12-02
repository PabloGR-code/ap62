<?php

    require_once "perro2.php";
    require_once "gato2.php";

    $perro= new perro("Tobby");
    $gato=new gato ("kay");

    echo $perro->presentacion(). ":" . $perro-> hacerSonido();
    echo "<br>";
    echo $gato->presentacion(). ":" . $gato->hacerSonido();