<?php

    require_once "animal.php";

    class gato extends animal{

        public function hacerSonido(){
            return "miau";
        }
    }