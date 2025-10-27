<?php
abstract class Monoplaza {
    protected $nombrePiloto;
    protected $nacionalidad;
    protected $numeroMonoplaza;
    protected $escuderia;
    protected $cantidadPuntos;

    //Constructores
    public function __construct($pNombrePiloto, $pNacionalidad, $pNumeroMonoplaza, $pEscuderia, $pCantidadPuntos) {
        $this->nombrePiloto = $pNombrePiloto;
        $this->nacionalidad = $pNacionalidad;
        $this->numeroMonoplaza = $pNumeroMonoplaza;
        $this->escuderia = $pEscuderia;
        $this->cantidadPuntos = $pCantidadPuntos;
    }

    //Getters y Setters
    public function getNombrePiloto() {
        return $this->nombrePiloto;
    }
    public function getNacionalidad() {
        return $this->nacionalidad;
    }
    public function getNumeroMonoplaza() {
        return $this->numeroMonoplaza;
    }
    public function getEscuderia() {
        return $this->escuderia;
    }
    public function getCantidadPuntos() {
        return $this->cantidadPuntos;
    }
    
    public function setNombrePiloto($pNombrePiloto) {
        $this->nombrePiloto = $pNombrePiloto;
    }
    public function setNacionalidad($pNacionalidad) {
        $this->nacionalidad = $pNacionalidad;
    }
    public function setNumeroMonoplaza($pNumeroMonoplaza) {
        $this->numeroMonoplaza = $pNumeroMonoplaza;
    }
    public function setEscuderia($pEscuderia) {
        $this->escuderia = $pEscuderia;
    }
    public function setCantidadPuntos($pCantidadPuntos) {
        $this->cantidadPuntos = $pCantidadPuntos;
    }

    abstract public function posicionValida($posicion);
    abstract public function otorgarPuntos($posicion, $vueltaRapida);
    
}
?>