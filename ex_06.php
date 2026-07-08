<?php

function converterTemperatura($valor, $origem, $destino){


    if ($origem == 'C' && $destino == 'F') {
        return ($valor * 9/5) + 32;
    } elseif ($origem == 'F' && $destino == 'C') {
        return ($valor - 32) * 5/9;
    } elseif ($origem == 'C' && $destino == 'K') {
        return $valor + 273.15;
    } elseif ($origem == 'K' && $destino == 'C') {
        return $valor - 273.15;
    } elseif ($origem == 'F' && $destino == 'K') {
        return ($valor - 32) * 5/9 + 273.15;
    } elseif ($origem == 'K' && $destino == 'F') {
        return ($valor - 273.15) * 9/5 + 32;
    } else {
        return "Valor inválido";
    }
}

converterTemperatura(25, 'C', 'F');

echo "<h1> Conversão: </h1>";

echo "100C em Fahrenheit: " . converterTemperatura(100, 'C', 'F') . "F<br>";
echo "212F em Celsius: " . converterTemperatura(212, 'F', 'C') . "C<br>";
echo "100C em Kelvin: " . converterTemperatura(100, 'C', 'K') . "K<br>";

?>