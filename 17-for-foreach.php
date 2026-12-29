<?php

for ($contador = 0; $contador <=10; $contador++ ):
	//echo "contador é $contador <br>";
	echo "8 X $contador =".($contador*8)."<br>";

endfor;

echo "<hr>";

//foreach é utilizado para percorrer arrays

$cores = array("Verde","vermelho","Azul","preto");

foreach ($cores as $indice => $valor):
	echo $indice."-".$valor."<br>";

endforeach;