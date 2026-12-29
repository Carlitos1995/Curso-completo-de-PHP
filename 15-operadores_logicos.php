<?php
/*
	Operadores  logicos nos permitem fazer comparacoes entre as expressoes

	e(&& - and)
	ou(|| - or)
	ou exclusivo (xor)

	negacao (!)
*/

$idade = 25;
$nome = "Rodrigo";

if(($idade == 23) && ($nome == "Carlos")):
	echo "É verdadeiro";
else:
	echo "É falso";
endif;