// HASTA QUE PONGA 0
<?php
$numero = 1;

while($numero != 0){
    
    $numero = readline("ponga el numero: ");
    
    echo "numero dado: " . $numero . "\n";
}
?>

// LOS NUMEROS DEL 1 AL 20
<?php
$i = 1;

while($i <= 20){
    
    echo $i . "\n";
    
    $i++;
}
?>

// SUMA DE NUMEROS HASTA 100
<?php
$suma = 0;

while($suma <= 100){
    
    $numero = readline("ingresa un numero: ");
    
    $suma = $suma + $numero;
    
    echo "Suma actual: " . $suma . "\n";
}
?>
//
<?php
$contraa = "";

while($contraa != "anaynicolklasmejores"){
    
    $contraa = readline("cual es su contraseña: ");
    
    if($contraa != "anaynicolklasmejores"){
        echo "contraseña incorrecta\n";
    }
}

echo "contraseña correcta";
?>

// CONTAR CUANTOS NUMEROS SON MAYORES A 10 
<?php
$numeros = [2, 18, 3, 39, 56];
$contador = 0;

foreach($numeros as $numero){
    
    if($numero > 10){
        $contador++;
    }
}

echo "mayores a 10: " . $contador;
?>