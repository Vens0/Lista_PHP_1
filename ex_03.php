<?php

function mascararCpf($cpf){

return $cpfMascarado = substr_replace($cpf, '***.***.*', 0, 9);

}

$cpf = "123.456.999-12";
echo mascararCpf($cpf);

?>
