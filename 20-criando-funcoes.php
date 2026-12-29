<?php
// Criando funcoes

function exibirNome($nome){
	echo "Meu nome é Carlitos";
}

exibirNome("Carlos Neto");

echo "<hr>";

function calcularMedia($nome, $n1, $n2, $n3, $n4){
	$media = ($n1 + $n2 +$n3 + $n4) / 4;
	if($media >= 7):
		echo "$nome foi aprovado com a média $media.";
	else:
		echo "$nome foi reprovado";
	endif;

}

calcularMedia("Calili",5,7,9,10);
echo "<br>";
calcularMedia("Ana",7,2,4,5);