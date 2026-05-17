echo "EJERCIOS CON ARREGLOS (LISTAS)";
// IMPRIMIR LOS NOMBRES 
<?php
$nombres = ["Ana", "Nicolk", "Isa", "Daya", "Edison"];

foreach($nombres as $nombre){
    echo $nombre . "\n";
}
?>

// IMPRIMIR LOS COLORES CON FOREACH
<?php
$colores = ["rosa", "blanco", "morado", "gris"];

foreach($colores as $color){
    echo $color . "\n";
}
?>

// BUSCAR UN ELEMENTO 
<?php
$frutas = ["mango", "mora", "uva", "maracuya"];
$buscar = "uva";

if(in_array($buscar, $frutas)){
    echo "encontrado";
}else{
    echo " no encontrado";
}
?>
// SUMA DE UN ARREGLO
<?php
$numeros = [4, 5, 3, 2, 4];

$suma = 4 + 5 + 3 + 2 + 4;

$promedio = $suma / 5;

echo $promedio;
?>

// DE MENOR A MAYOR
<?php
$numeros = [7, 4, 1, 11, 6];

sort($numeros);

foreach($numeros as $numero){
    echo $numero . "\n";
}
?>