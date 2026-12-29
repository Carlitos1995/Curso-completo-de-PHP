<?php
// Constantes
define("NOME", "Carlos Augusto Neto");
define("IDADE", 67);
define("ALTURA", 1.89);
define("CASADO", true);

define("TIMES", ['vasco','flamengo','santos']);

echo 'Meu nome é'.NOME.' e minha idade é'.IDADE.'e minha altura é'.ALTURA.'.';
echo "<hr>";

echo TIMES[1];


function exibeNome(){
	echo NOME;
}

exibeNome();
