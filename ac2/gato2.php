<?php

    require_once "animal2.php";

    class gato extends animal{

        public function __construct($nombre= "") {
            parent::__construct($nombre);
        }

        public function presentacion(){
            return "Soy un gato y me llamo $this->nombre";
        }

        public function hacerSonido(){
            return "miau";
        }
    }