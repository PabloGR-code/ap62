<?php

    class animal {

        protected $nombre;

        public function presentacion(){
            return "Soy un animal llamado $this->nombre";
        }

        public function __construct($nombre = "") {
            $this->nombre=$nombre;
        }

        public function hacerSonido(){
            return "Sonido generico";
        }

    }