<?php /*indicamos inicio código en PHP*/

/*DECLARACIÓN DE VARIABLES: COMIENZA SIEMPRE CON $*/

$integerNum = 37;
$doubleNum = 1.75;
$string = "Hola, mundo";
$isGalego = true;

/*IMPRIMIR VARIABLES */

echo "Valor integer: " . $integerNum . "<br>";
echo "Valor double: " . $doubleNum . "<br>";
echo "Valor string: " . $string . "<br>";
echo "Valor boolean: " . $isGalego . "<br>";

/*DECLARACIÓN DE UNA CONSTANTE */

define("MY_NAME", "Oscar Mesejo");

echo "<h1>" . MY_NAME . "</h1>";

?>