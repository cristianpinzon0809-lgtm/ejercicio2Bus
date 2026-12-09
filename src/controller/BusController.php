<?php

namespace controller;

use model\Bus;
use view\VistaBus;

class BusController {
    private VistaBus $vista;
    /**
     * @param VistaBus $vista
     */

    public function __construct(VistaBus $vista) {
        $this->vista = $vista;
    }

    public function demostrar() {
        $bus = new Bus("ZCC234", 50, 2.5, 30, 10, 40, 0);
        $this->vista->mostrarInformacion($bus);
        foreach ($bus as $bus) {
            $this->vista->mostrarInformacion($bus);
        }
        }

}
