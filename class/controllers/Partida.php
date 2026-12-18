<?php
namespace Utils\Controllers;

use Utils\Templates\Plantilla;

class Partida {
    const MAX_INTENTOS = 14;

    static public function guardar_jugada($jugada){
        $_SESSION['jugadas'][] = $jugada;
    }

    static public function get_jugadas(){
        return $_SESSION['jugadas'] ?? [];
    }

    static public function get_numero_jugadas(){
        return count(self::get_jugadas());
    }

    static public function get_total_colores(){
        $totales = [];
        foreach (Clave::COLORES as $color) {
            $totales[$color] = 0;
        }
        foreach (self::get_jugadas() as $jugada) {
            foreach ($jugada['colores'] as $color) {
                $totales[$color]++;
            }
        }
        return $totales;
    }

    static public function get_total_colores_html(){
        return Plantilla::get_html_total_colores(self::get_total_colores());
    }

    static public function get_ultimos_aciertos(){
        $numero = self::get_numero_jugadas();
        return $numero == 0 ? 0 : self::get_jugadas()[$numero - 1]['posiciones'];
    }

    static public function is_ganada(){
        $numero = self::get_numero_jugadas();
        if ($numero == 0) {
            return false;
        }
        return self::get_jugadas()[$numero - 1]['posiciones'] == 4;
    }

    static public function ha_terminado(){
        return self::is_ganada() || self::get_numero_jugadas() >= self::MAX_INTENTOS;
    }

    static public function reiniciar(){
        unset($_SESSION['clave']);
        unset($_SESSION['jugadas']);
        Clave::get_clave();
    }

    static public function get_historico_jugadas_html(){
        return Plantilla::get_html_historico(self::get_jugadas());
    }
}

?>
