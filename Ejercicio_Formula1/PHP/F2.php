<?php
    class F2 extends Monoplaza {
        private $minPuntosSuperlicenciaParaSubirAF1;

        //Constructor
        public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos, $pMinPuntosSuperlicenciaParaSubirAF1) {
            parent::__construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos);
            $this->minPuntosSuperlicenciaParaSubirAF1 = $pMinPuntosSuperlicenciaParaSubirAF1;
        }

        //Getters y Setters
        public function getMinPuntosSuperlicenciaParaSubirAF1() {
            return $this->minPuntosSuperlicenciaParaSubirAF1;
        }
        public function setMinPuntosSuperlicenciaParaSubirAF1($pMinPuntosSuperlicenciaParaSubirAF1) {
            $this->minPuntosSuperlicenciaParaSubirAF1 = $pMinPuntosSuperlicenciaParaSubirAF1;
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
                        $puntos +=7;
                        break;
                    case 4:
                        $puntos +=6;
                        break;
                    case 5:
                        $puntos +=5;
                        break;
                    case 6:
                        $puntos +=4;
                        break;
                    case 7:
                        $puntos +=3;
                        break;
                    case 8:
                        $puntos +=2;
                        break;
                    case 9:
                        $puntos +=1;
                        break;
                    default:
                        $puntos += 0;
                        // No se otorgan puntos para posiciones fuera del top 9 
                        break;
                }

            // Otorga 1 punto adicional por la vuelta rápida si está en el top 10
            if($vueltaRapida && $posicion <=10){
                $puntos += 1;
            }
            $this->setCantidadPuntos($puntos);
        }

        public function posicionValida($posicion){
            if($posicion >=1 && $posicion<=24){
                return true;
            }
            else{
                return false;
            }
        }

        public function subirCategoria($pNombrePatrocinadorPrincipal) {
            // subir de categoría de F2 a F1
            return new F1(
                $this->nombrePiloto, 
                $this->nacionalidad, 
                $this->numeroMonoplaza, 
                $this->escuderia, 
                $this->cantidadPuntos,
                 $this->$pNombrePatrocinadorPrincipal);
        }
    }
?>
