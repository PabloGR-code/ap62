<?php

    require 'autoload.php';


    $perro= new perro("Tobby");
    $gato=new gato ("kay");

    echo $perro->presentacion(). ":" . $perro-> hacerSonido();
    echo "<br>";
    echo $gato->presentacion(). ":" . $gato->hacerSonido();