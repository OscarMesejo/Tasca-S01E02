<?php

function calcular($num1, $num2, $operacion) {
    if ($operacion == "suma") {
        return $num1 + $num2;
    } elseif ($operacion == "resta") {
        return $num1 - $num2;
    } elseif ($operacion == "multiplicación") {
        return $num1 * $num2;
    } elseif ($operacion == "división") {
        if ($num2 != 0) {
            return $num1 / $num2;
        } else {
            return "Error: no puedes divivir entre 0";
        }
    } else {
        return "Operación no válida";
    }
}

echo calcular(8, 2, "suma");

?>