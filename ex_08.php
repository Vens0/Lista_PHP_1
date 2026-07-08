<?php

$nomeQuebrado = '';
$nomes = ["Alberto", "Carlos", "Jorge", "Iago", "Gustavo", "Beatriz", "Henrique" , "Kauan", "Fernando", "Emanuelly", "Duda"];

function ordenarNomes($nomes){

sort($nomes);

return $nomeQuebrado = implode("<br>", $nomes);

}

echo "Nomes em ordem: " . "<br>" . ordenarNomes($nomes);

?>
