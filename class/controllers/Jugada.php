<?php
namespace Utils\Controllers;

use Utils\Templates\Plantilla;

class Jugada {
    private $colores;
    private $posiciones = 0;
    private $aciertos = 0;

    public function __construct($colores){
        $this->colores = $colores;
    }

    public function validar_jugar(){
        if (!is_array($this->colores) || count($this->colores) != 4) {
            return false;
        }
        foreach ($this->colores as $color) {
            if (!in_array($color, Clave::COLORES)) {
                return false;
            }
        }
        return true;
    }

    public function jugar(){
        $clave = Clave::get_clave();
        $this->contar_colores($clave);
        $this->contar_posiciones($clave);
    }

    private function contar_colores($clave){
        foreach ($clave as $color) {
            if (in_array($color, $this->colores)) {
                $this->aciertos++;
            }
        }
    }

    private function contar_posiciones($clave){
        foreach ($this->colores as $posicion => $color) {
            if ($color == $clave[$posicion]) {
                $this->posiciones++;
            }
        }
    }

    public function save_jugada(){
        $jugada = [
            'colores' => $this->colores,
            'posiciones' => $this->posiciones,
            'aciertos' => $this->aciertos
        ];
        Partida::guardar_jugada($jugada);
        return Plantilla::get_html_jugada_actual($jugada, Partida::get_numero_jugadas());
    }
}

?>
