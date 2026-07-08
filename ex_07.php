<?php

calcularDesconto(1200);

function calcularDesconto($compra) {
    

    if ($compra < 100) {
        return $compra;
    } elseif ($compra < 500) {
        $totalDesconto = 0.10;
    } else if ($compra < 1000){
        $totalDesconto = 0.20;
    } else{
        $totalDesconto = 0.30;
    }

    $desconto = $compra * $totalDesconto;
    $valorFinal = $compra - $desconto;

    echo "O valor da compra é de: " . $compra . "<br>";
    echo "O valor do desconto fica:  " . $desconto . "<br>";
    echo "O valor final com desconto é de: " . $valorFinal . "<br>";
}



?>