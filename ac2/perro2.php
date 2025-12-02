<?php

    require_once "animal2.php";

    class perro extends animal {


        public function __construct($nombre="") {
            parent::__construct($nombre);
        }

        public function presentacion(){
            return "Soy un perro y me llamo $this->nombre";
        }

        public function hacerSonido(){
            return "guau";
        }


    }