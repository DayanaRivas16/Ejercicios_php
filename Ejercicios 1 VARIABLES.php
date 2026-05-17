 //SUMAR 2 NUMEROS
 <?php
 echo"ingrese el primer numero: ";
$num1 = readline();
echo "ingrese el segundo numero: ";
$num2 = readline();

$suma = $num1 + $num2;

echo "la suma es: " . $suma;
?>

//RESTAR, MULTIPLICAR Y DIVIDIR 2 NUMEROS
<?php
$numero1 = 20;
$numero2 = 5;

$resta = $numero1 - $numero2;
$multiplicacion = $numero1 * $numero2;
$division = $numero1 / $numero2;

echo "resta es: " . $resta . "\n";
echo "multiplicación es: " . $multiplicacion . "\n";
echo "división es: " . $division;
?>

// CUADRADO Y CUBO
<?php
echo "ingrese un numero: ";
$numero = readline();

$cuadrado = $numero ** 2;
$cubo = $numero ** 3;

echo "cuadrado : " . $cuadrado . "\n";
echo "cubo : " . $cubo;
?>

// CONVERSION DE TEMPERATURA DE CELSIUS A FAHRENHEIT
<?php
echo "ingrese los grados pero en celsius: ";
$celsius = readline();

$fahrenheit = ($celsius * 9/5) + 32;

echo " en fahrenheit es: " . $fahrenheit;
?>

// AREA DE UN TRIANGULO
<?php
echo "ponga la base";
$base = readline();
echo "ponga la altura";
$altura = readline();

$area = ($base * $altura) / 2;

echo "el area es: " . $area;
?>

