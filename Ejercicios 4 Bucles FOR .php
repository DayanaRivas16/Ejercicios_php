// IMPRIMIR LOS NUMEROS DEL 1 AL 10
<?php
for($i = 1; $i <= 10; $i++){
    echo $i . "\n";
}
?>

// TABLA DEL 2
<?php
$numero = 2;

for($i = 1; $i <= 10; $i++){
    echo ($numero * $i) . "\n";
}
?>

// SUMA DE NUMEROS DEL 1 AL 100
<?php
$suma = 0;

for($i = 1; $i <= 100; $i++){
    $suma = $suma + $i;
}

echo "La suma es: " . $suma;
?>

//SUMA DE LOS NUMEROS PARES DEL 1 AL 50
<?php
$suma = 0;

for($i = 1; $i <= 50; $i++){
    if($i % 2 == 0){
        $suma = $suma + $i;
    }
}

echo "la suma es: " . $suma;
?>

// LOS NUMEROS DEL 10 AL 1

<?php
for($i = 10; $i >= 1; $i--){
    echo $i . "\n";
}
?>

