<?php

class F1 extends Monoplaza {
    private $nombrePatrocinadorPrincipal;

    //Constructor
    public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos, $pNombrePatrocinadorPrincipal)
    {
        parent::__construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos);
        $this->nombrePatrocinadorPrincipal = $pNombrePatrocinadorPrincipal;
    }

    //Getters y Setters
    public function getNombrePatrocinadorPrincipal()
    {
        return $this->nombrePatrocinadorPrincipal;
    }
    public function setNombrePatrocinadorPrincipal($pNombrePatrocinadorPrincipal)
    {
        $this->nombrePatrocinadorPrincipal = $pNombrePatrocinadorPrincipal;
    }

        public function otorgarPuntos($posicion, $vueltaRapida) {

            $pos_valida = $this->posicionValida($posicion);
            if (!$pos_valida){
                throw new InvalidArgumentException("La posición debe estar entre 1 y 22"); 
                /* InvalidArgumentException significa que se utiliza para comprobar si la posición es invalida,
                en este caso esta fuera del rango.
                */
            }
            $puntos = $this->getCantidadPuntos();

            switch ($posicion) {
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
                default:
                    $puntos += 0;
                    // No se otorgan puntos para posiciones fuera del top 10
                    break;
            }

            // Otorga 1 punto adicional por la vuelta rápida si está en el top 10
            if ($vueltaRapida && $posicion <= 10) {
                $puntos += 1;
            }
            $this->setCantidadPuntos($puntos);
        }

        public function posicionValida($posicion){
            if($posicion >=1 && $posicion<=22){
                return true;
            }
            else{
                return false;
            }
        }

        public function subirCategoria($nombrePatrocinadorPrincipal) {
            // No hay categoría superior a F1 porque es la máxima categoría
            return null; 
        }
        


    }
?>