<?php

$X = 8;
$Y = 2;
$N = 2.5;
$M = 5.5;

echo "X = $X, Y = $Y<br>";
echo "Suma: " . ($X + $Y) . "<br>";
echo "Resta: " . ($X - $Y) . "<br>";
echo "Multiplicación: " . ($X * $Y) . "<br>";
echo "División: " . ($X % $Y) . "<br><br>";

echo "N = $N, M = $M<br>";
echo "Suma: " . ($N + $M) . "<br>";
echo "Resta: " . ($N - $M) . "<br>";
echo "Multiplicación: " . ($N * $M) . "<br>";
echo "División: " . fmod($N, $M) . "<br><br>";

echo "Doble de X: " . ($X * 2) . "<br>";
echo "Doble de Y: " . ($Y * 2) . "<br>";
echo "Doble de N: " . ($N * 2) . "<br>";
echo "Doble de M: " . ($M * 2) . "<br><br>";

echo "Suma total: " . ($X + $Y + $N + $M) . "<br>";
echo "Multiplicación total: " . ($X * $Y * $N * $M) . "<br><br>";

?>