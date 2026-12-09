<?php
namespace model;

class Bus {
    private $placa;
    private $capacidadPasajeros;
    private $precioPasaje;
    private $pasajerosActuales;
    private $subirPasajeros;
    private $totalPasajeros;
    private $dineroAcumulado;

    public function __construct($placa, $capacidadPasajeros, $precioPasaje, $pasajerosActuales, $subirPasajeros, $totalPasajeros, $dineroAcumulado) {
        $this->placa = $placa;
        $this->capacidadPasajeros =$capacidadPasajeros;
        $this->precioPasaje = $precioPasaje;
        $this->pasajerosActuales = $pasajerosActuales;
        $this->subirPasajeros = $subirPasajeros;
        $this->totalPasajeros = $totalPasajeros;
        $this->dineroAcumulado = $dineroAcumulado;
    }

    public function getplaca() {
        return $this->placa;
    }

    public function getcapacidadPasajeros() {
        return $this->capacidadPasajeros;
    }

    public function getprecioPasaje() {
        return $this->precioPasaje;
    }

    public function getpasajerosActuales() {
        return $this->pasajerosActuales;
    }

    public function gettotalPasajeros() {
        return $this->totalPasajeros;
    }

    public function getdineroAcumulado() {
        return $this->dineroAcumulado;
    }

    public function setPlaca($placa) {
        $this->placa = $placa;
    }

    public function setCapacidadPasajeros($capacidadPasajeros) {
        $this->capacidadPasajeros = $capacidadPasajeros;
    }

    public function setPrecioPasaje($precioPasaje) {
        $this->precioPasaje = $precioPasaje;
    }

    public function setPasajerosActuales($pasajerosActuales) {
        $this->pasajerosActuales = $pasajerosActuales;
    }

    public function TotalPasajeros($totalPasajeros) {
        $this->totalPasajeros = $totalPasajeros;
    }

    public function subirPasajeros($subirPasajeros) {
        if (($this->pasajerosActuales + $subirPasajeros) <= $this->capacidadPasajeros) {
            $this->pasajerosActuales += $subirPasajeros;
            $this->totalPasajeros += $subirPasajeros;
            $this->dineroAcumulado += ($subirPasajeros * $this->precioPasaje);
            return true;
        }
        return false;
    }

    public function mostrartInformacion (){
        return "Placa: {$this->placa} | CapacidadPasajeros: {$this->capacidadPasajeros} | PrecioPasaje: {$this->precioPasaje} |PasajerosActuales: {$this->pasajerosActuales} | SubirPasajeros: {$this->subirPasajeros} | TotalPasajeros: {$this->totalPasajeros} |DineroAcumulado: {$this->dineroAcumulado}";

    }

    
}