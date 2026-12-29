<?php
/*
*condicionais
*if
*else
*elseif
*/

$numero = 50;

if ($numero == 10):
	echo "É igual a 10";
elseif ($numero <= 9):
	echo "É menor ou igual a 9";
else:
	echo "é diferente de 10";
endif;


echo "<hr>";

$media = 7;

echo ($media >= 7) ? "Aprovado!" : "Reprovado!";



/////
echo "<hr>";

/*
condicionais
switch
case
*/

$cor = "Azull";

switch ($cor):
	case 'vermelho':
		echo "A sua cor preferida é vermelho";
		break;

	case 'verde':
		echo "A sua cor preferida é verde";
		break;

	case 'Azul':
		echo "A sua cor preferida é azul";
		break;
	
	default:
		echo "Cor nao encontrada!";
		break;
endswitch;
