<?php

function calcularSuma($puntos1, $puntos2, $puntos3){
    return $puntos1 + $puntos2 + $puntos3;
}

function calcularMedia($puntos1, $puntos2, $puntos3){
    return $puntos1 + $puntos2 + $puntos3 / 3;
}

function clasificar($media){
    if($media < 4000){
        return "El nivel jugador es principiante";
    } else if($media <  8000){
        return "El nivel del jugador es intermedio";
    }else{
        return "El nivel del jugador es profesional";
    }
    
    $suma = calcularSuma($puntos1, $puntos2, $puntos3);
    $media = calcularMedia($puntos1, $puntos2, $puntos3);
    $clasificacion = clasificar($media);

    echo "Total suma de las puntuaciones es: $suma<br>";
    echo "La media de las puntuaciones es: $media<br>";
    echo "La clasificación es: $clasificacion<br>";

}
?>