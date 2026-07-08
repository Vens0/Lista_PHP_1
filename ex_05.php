<?php


function analisarTexto($textoContagem){
      $palavras = str_word_count($textoContagem);
      $caracteres = strlen($textoContagem);
      $vogais = preg_match_all('/[aeiou]/i', $textoContagem);
      $consoantes = $caracteres - $vogais;
      return [
          'palavras' => $palavras,
          'caracteres' => $caracteres,
          'vogais' => $vogais,
          'consoantes' => $consoantes,
      ];
}

$textoContagem = "It's bugging me
Grating me
And twisting me around
Yeah, I'm endlessly
Caving in
And turning inside out

'Cause I want it now
I want it now
Give me your heart and your soul
And I'm breaking out
I'm breaking out
Last chance to lose control

Yeah, it's holding me
Morphing me
And forcing me to strive
To be endlessly
Cool within
And dreaming I'm alive

'Cause I want it now
I want it now
Give me your heart and your soul
I'm not breaking down
I'm breaking out
Last chance to lose control

And I want you now
I want you now
I feel my heart implode
And I'm breaking out
Escaping now
Feeling my faith erode ";

$texto = "It's bugging me <br>
Grating me <br>
And twisting me around <br>
Yeah, I'm endlessly <br>
Caving in <br>
And turning inside out <br> <br>

'Cause I want it now <br>
I want it now <br>
Give me your heart and your soul <br>
And I'm breaking out <br>
I'm breaking out <br>
Last chance to lose control <br> <br>

Yeah, it's holding me <br>
Morphing me <br>
And forcing me to strive <br>
To be endlessly <br>
Cool within <br>
And dreaming I'm alive <br> <br>

'Cause I want it now <br>
I want it now <br>
Give me your heart and your soul <br>
I'm not breaking down <br>
I'm breaking out <br> 
Last chance to lose control <br> <br>

And I want you now <br>
I want you now <br>
I feel my heart implode <br>
And I'm breaking out <br>
Escaping now <br>
Feeling my faith erode <br>";

echo $texto . "<br>";

echo "Quantidade de palavras: " . analisarTexto($textoContagem)['palavras'] . "<br>";
echo "Quantidade de caracteres: " . analisarTexto($textoContagem)['caracteres'] . "<br>";
echo "Quantidade de vogais: " . analisarTexto($textoContagem)['vogais'] . "<br>";
echo "Quantidade de consoantes: " . analisarTexto($textoContagem)['consoantes'] . "<br>";

?>