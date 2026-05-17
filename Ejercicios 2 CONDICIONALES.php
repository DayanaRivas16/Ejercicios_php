//PAR O IMPAR
<?php
$numero12 = 36;

if($numero12 % 2 == 0){
    echo "par";
}else{
    echo "impar";
}
?>

// MAYOR O MENOR
<?php
$edad = 3;

if($edad >= 18){
    echo "mayor";
}else{
    echo "menor";
}
?>

// COMPARAR
<?php
$numero30 = 37;
$numero45 = 500;

if($numero30 > $numero45){
    echo "mayor : " . $numero30;
}else{
    echo " mayor: " . $numero45;
}
?>

// PROMEDIO DE NOTAS
<?php
$nota1 = 4.4;
$nota2 = 4.5;
$nota3 = 2.5;

$promedio = ($nota1 + $nota2 + $nota3) / 3;

echo "promedio : " . $promedio . "\n";

if($promedio >= 3.0){
    echo "si pasa";
}else{
    echo "no pasa";
}
?>

<?php
$contra = "dayanayisabelita";

if($contra == "dayanayisabelita"){
    echo "contraseña correcta";
}else{
    echo "contraseña incorrecta";
}
?>