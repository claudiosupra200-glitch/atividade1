<?php

function soma ($valor1, $valor2){
    
    $resultado = $valor1 + $valor2;

    return $resultado;
}

$valor1 = $_POST["valor1"];
$valor2 = $_POST["valor2"];

echo "A soma de ".$valor1. " + ".$valor2. " é: " . soma($valor1, $valor2);

?>