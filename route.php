<?php

use Utils\Controllers\Clave;
use Utils\Controllers\Jugada;
use Utils\Controllers\Partida;

$opcion = $_POST["submit"] ?? "";
$ver_ocultar_clave = "Ver Clave";
$view = "layout";

switch ($opcion) {
    case "Empezar":
        Partida::reiniciar();
        break;
    case "Ver Clave":
        $ver_ocultar_clave = "Ocultar Clave";
        $html_clave = Clave::get_html_clave();
        break;
    case "Ocultar Clave":
        $ver_ocultar_clave = "Ver Clave";
        break;

    case "Porcentajes":
        $html_total_colores = Partida::get_total_colores_html();
        break;

    case "Resetear clave":
        Partida::reiniciar();
        $mensaje_js="Se ha reseteado la password";
        $titulo_js = "Clave reseteada";
        break;
    case "Jugar":
        if (Partida::ha_terminado()) {
            $view = "fin";
            break;
        }
        $partida = $_POST["combinacion"] ?? "";
        $jugada = new Jugada($partida);
        if ($jugada->validar_jugar()){
            $jugada->jugar();
            $html_jugada_actual = $jugada->save_jugada();
            if (Partida::ha_terminado()) {
                $view = "fin";
            }
        }else{
            $mensaje_js="Debe de seleccionar 4 colores";
            $titulo_js="Error en la jugada";
        }
        break;
    case "Nueva partida":
        Partida::reiniciar();
        $view = "presentacion";
        break;
    default:
        $view = "presentacion";
}

$html_historico = Partida::get_historico_jugadas_html();

if ($view == "fin") {
    $ganado = Partida::is_ganada();
    $numero_jugadas = Partida::get_numero_jugadas();
    $html_clave = Clave::get_html_clave();
    $aciertos = Partida::get_ultimos_aciertos();
}
