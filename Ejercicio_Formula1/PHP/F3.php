<?php
    class F3 extends Monoplaza {
        private $nombreAcademiaDelPiloto;

        //Constructor
        public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos, $pNombreAcademiaDelPiloto) {
            parent::__construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos);
            $this->nombreAcademiaDelPiloto = $pNombreAcademiaDelPiloto;
        }

        //Getters y Setters
        public function getNombreAcademiaDelPiloto() {
            return $this->nombreAcademiaDelPiloto;
        }

        public function setNombreAcademiaDelPiloto($pNombreAcademiaDelPiloto) {
            $this->nombreAcademiaDelPiloto = $pNombreAcademiaDelPiloto;
        }

        public function otorgarPuntos($posicion, $vueltaRapida) {
            $puntos = $this->getCantidadPuntos();
                switch($posicion){
                    case 1: 
                        $puntos += 10;
                        break;
                    case 2:
                        $puntos += 8;
                        break;
                    case 3:
                        $puntos += 7;
                        break;
                    case 4:
                        $puntos += 6;
                        break;
                    case 5:
                        $puntos += 5;
                        break;
                    case 6:
                        $puntos += 4;
                        break;
                    case 7:
                        $puntos += 3;
                        break;
                    case 8:
                        $puntos += 2;
                        break;
                    case 9:
                        $puntos += 1;
                        break;
                    default :
                        $puntos += 0;
                        // No se otorgan puntos para posiciones fuera del top 9
                        break;
                }
                //A F3 en este caso no se le otorgaran puntos extra por vuelta rápida
        }

        public function posicionValida($posicion){
            if($posicion >=1 && $posicion<=30){
                return true;
            } else {
                return false;
            }
        }

        public function subirCategoria($pMinPuntosSuperlicenciaParaSubirAF1){
            // subir de categoría de F3 a F2
            return new F2(
                $this->nombrePiloto, 
                $this->nacionalidad, 
                $this->numeroMonoplaza, 
                $this->escuderia, 
                $this->cantidadPuntos, 
                $this->$pMinPuntosSuperlicenciaParaSubirAF1);
        }
    }
?>
