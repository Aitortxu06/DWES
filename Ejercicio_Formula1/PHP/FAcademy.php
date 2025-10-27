<?php
    class FAcademy extends Monoplaza {
        private $potenciaMaxima;

        //Constructor
        public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos, $pPotenciaMaxima) {
            parent::__construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos); # Hacer el super en PHP
            $this-> potenciaMaxima = $pPotenciaMaxima;
        }

        //Getters y Setters
        public function getPotenciaMaxima() {
            return $this->potenciaMaxima;
        }
        public function setPotenciaMaxima($pPotenciaMaxima) {
            $this->potenciaMaxima = $pPotenciaMaxima;
        }

        //Métodos
        public function otorgarPuntos($posicion, $vueltaRapida) {
            //Esto lo hacemos para comprobar que solo hay este numero de pilotos en FAcademy y si hay uno fuera del rango ps nos saca un mensage de error. 
            $pos_valida = $this->posicionValida($posicion);
            if (!$pos_valida){
                throw new InvalidArgumentException("La posición debe estar entre 1 y 18"); 
                /* InvalidArgumentException significa que se utiliza para comprobar si la posición es invalida,
                en este caso esta fura del rango.
                */
            }
            $puntos = $this->getCantidadPuntos();
                switch($posicion){
                    case 1: 
                        $puntos += 18;
                        break;
                    case 2:
                        $puntos += 15;
                        break;
                    case 3:
                        $puntos += 12;
                        break;
                    case 4:
                        $puntos += 10;
                        break;
                    case 5:
                        $puntos += 8;
                        break;
                    case 6:
                        $puntos += 6;
                        break;
                    case 7:
                        $puntos += 4;
                        break;
                    case 8:
                        $puntos += 2;
                        break;
                    case 9:
                        $puntos += 1;
                        break;
                    default:
                        $puntos += 0;
                        // No se otorgan puntos para posiciones fuera del top 9
                        break;
                }

                // Otorga 1 punto adicional por la vuelta rápida si está en el top 10
                if ($vueltaRapida && $posicion <= 10) {
                    $puntos += 1;
                }
                $this->setCantidadPuntos($puntos);
        }

        public function posicionValida($posicion) {
            if($posicion >=1 && $posicion<=18){
                return true;
            }
            else{
                return false;
            }
        }

        public function subirCategoria($pPaisCategoria) {
            // subir de categoría de FAcademy a F4
            return new F4(
                $this->nombrePiloto, 
                $this->nacionalidad, 
                $this->numeroMonoplaza, 
                $this->escuderia, 
                $this->cantidadPuntos,
                $this->$pPaisCategoria);

        }
    }
?>
