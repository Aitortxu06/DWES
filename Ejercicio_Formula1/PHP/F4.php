<?php
  class F4 extends Monoplaza {
        private $paisCategoria;

        //Constructor
        public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos, $pPaisCategoria) {
            parent::__construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos);
            $this->paisCategoria = $pPaisCategoria;
        }

        //Getters y Setters
        public function getPaisCategoria() {
            return $this->paisCategoria;
        }

        public function setPaisCategoria($pPaisCategoria) {
            $this->paisCategoria = $pPaisCategoria;
        }

        public function otorgarPuntos($posicion, $vueltaRapida) {
            $puntos = $this->getCantidadPuntos();
                switch($posicion){
                    case 1: 
                        $puntos += 25;
                        break;
                    case 2:
                        $puntos += 18;
                        break;
                    case 3:
                        $puntos += 15;
                        break;
                    case 4:
                        $puntos += 12;
                        break;
                    case 5:
                        $puntos += 10;
                        break;
                    case 6:
                        $puntos += 8;
                        break;
                    case 7:
                        $puntos += 6;
                        break;
                    case 8:
                        $puntos += 4;
                        break;
                    case 9:
                        $puntos += 2;
                        break;
                    case 10:
                        $puntos += 1;
                        break;
                    default :
                        $puntos += 0;
                        // No se otorgan puntos para posiciones fuera del top 10
                        break;
                }
                //A F4 en este caso no se le otorgaran puntos extra por vuelta rápida
        }

        public function posicionValida($posicion){
            if($posicion >=1 && $posicion<=30){
                return true;
            }
            else{
                return false;
            }
        }

        public function subirCategoria($pNombreAcademiaDelPiloto) {
            // subir de categoría de F4 a F3
            return new F3(
                $this->nombrePiloto, 
                $this->nacionalidad, 
                $this->numeroMonoplaza, 
                $this->escuderia, 
                $this->cantidadPuntos,
                $this->$pNombreAcademiaDelPiloto);

        }
    }
?>
