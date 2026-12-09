<?php

namespace view;

use model\Bus;

class VistaBus {

/**
 * @param bus $bus
 */
public function mostrarInformacion(Bus $bus) {
    echo $bus->mostrartInformacion() . PHP_EOL;
}
}