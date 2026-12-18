<?php

namespace Utils\Templates;

use Utils\Controllers\Clave;
class Plantilla
{
    static public function get_form_jugadas(){
        $colores = Clave::COLORES;
        $html="";
        $anterior = $_POST["combinacion"] ?? [];
        if (count($anterior) != 4) {
            $anterior = [];
        }
        for ($n=0; $n<4; $n++){
            $elegido = $anterior[$n] ?? "";
            $clase = in_array($elegido, $colores) ? $elegido : "";
            $html.="<div class='flex flex-col gap-2'>";
            $html.="<select name='combinacion[]' class='select select-bordered $clase' 
           onchange='cambiarColor($n)' id='color$n'>\n";
            $html.="<option disabled selected>Color</option>\n";
            foreach ($colores as $color) {
                $selected = ($color == $elegido) ? "selected" : "";
                $html.="<option class='$color' value='$color' $selected>$color</option>\n";
            }
            $html.="</select>";
            $html.="</div>";

        }
        return $html;
    }

    static public function get_html_fichas($colores){
        $html="";
        foreach ($colores as $color) {
            $html.="<span class='ficha $color'></span>";
        }
        return $html;
    }

    static public function get_html_jugada_actual($jugada, $numero){
        $html = "<div class='resumen-jugada'>";
        $html .= "<h3 class='text-lg font-semibold mb-4'>Resultado de la jugada Actual número $numero</h3>";
        $html .= "<div class='flex gap-3 justify-center items-center mt-10 mb-5'>";
        $html .= self::get_html_fichas($jugada['colores']);
        $html .= "</div>";
        $html .= "<hr class='my-4 border-base-content/10'>";
        $html .= "<div class='grid grid-cols-2 text-center gap-4'>";
        $html .= "<div><p class='text-3xl font-bold text-success'>{$jugada['posiciones']}</p>";
        $html .= "<p>Posiciones correctas</p></div>";
        $html .= "<div><p class='text-3xl font-bold text-warning'>{$jugada['aciertos']}</p>";
        $html .= "<p>Colores correctos</p></div>";
        $html .= "</div>";
        $html .= "</div>";
        return $html;
    }

    static public function get_html_historico($jugadas){
        if (count($jugadas) == 0) {
            return "";
        }
        $html = "<table class='w-full text-center'>";
        foreach ($jugadas as $n => $jugada) {
            $numero = $n + 1;
            $html .= "<tr><td>$numero</td>";
            $html .= "<td><div class='flex justify-center gap-2 my-1'>";
            $html .= self::get_html_fichas($jugada['colores']);
            $html .= "</div></td>";
            $html .= "<td><span class='acierto-posicion'>{$jugada['posiciones']}</span></td>";
            $html .= "<td><span class='acierto-color'>{$jugada['aciertos']}</span></td></tr>";
        }
        $html .= "</table>";
        return $html;
    }

    static public function get_html_total_colores($totales){
        $html = "<div class='flex gap-4'>";
        foreach ($totales as $color => $total) {
            $html .= "<span class='ficha $color inline-flex justify-center items-center'>$total</span>";
        }
        $html .= "</div>";
        return $html;
    }
}
