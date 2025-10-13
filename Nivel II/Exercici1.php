<?php

echo "Cuántos minutos dura la llamada?";
    $minutos = readline();

function calcularCosteLlamada ($minutos){

    if($minutos <= 3){
        return 10;
    }else{
        $costeExtra = ($minutos) * 5;
        return 10 + $costeExtra;
    }
}
    echo "Coste de una llamada de " . ($minutos) . " es de : " . calcularCosteLlamada($minutos) . "céntimos <br>";
    echo "Coste de una llamada de " . ($costeExtra) . " es de : " . calcularCosteLlamada($costeExtra) . "céntimos <br>";


?>