<?php
/*
	Expressões regulares
	Define um padrão a ser usado para procurar ou substituir palavras ou grupos de palavras.

	^ indica o inicio da expressao, $ final da expressao -/ i- case sensitive

	[] conjunto de caracteres
	{} ocorrencias ?{0,1} *{0,} +{1, }
	/^[a-z0-9.\-\_]+@[a-z0-9-\_]+\.(com|br|com.br|net) $/

	^[0-9]{2}\/[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/ 
*/

$string = "ab";
$padrao = "/^[a-z0-9]{2}$/i";

if(preg_match($padrao , $string)):
	echo "Valido";
	echo "<hr>";
	echo $string;
else:
	echo "Invalido";
	echo "<hr>";
endif;

echo "<hr>";

$string = "contato@gmail.com";
$padrao = "/^[a-z0-9.\-\_]+@[a-z0-9.\-\_]+\.(com|br|com.br)$/i";

if(preg_match($padrao , $string)):
	echo "Valido";
	echo "<hr>";
	echo $string;
else:
	echo "Invalido";
	echo "<hr>";
endif;


echo "<hr>";

$string = "19/05/2019";
$padrao = "/^[0-9]{2}\/[0-9]{2}\/[0-9]{4}$/i";

if(preg_match($padrao , $string)):
	echo "Valido";
	echo "<hr>";
	echo $string;
else:
	echo "Invalido";
	echo "<hr>";
endif;