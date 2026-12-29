<?php
/*
	Funcoes para String
	strtoupper
	strtolower
	substr
	str_pad
	str_repeat
	strlen
	str_replace
	strpos
*/

$nome = "Carlos Augusto Neto";
$novoNome = strtoupper($nome);
echo $novoNome;
echo "<hr>";

$nome = "Carlos Augusto Neto";
$novoNome = strtolower($nome);
echo $novoNome;
echo "<hr>";


$mensagem = "Olá mundo";
echo substr($mensagem, 4, 4);

echo "<hr>";

$objecto ="mouse";
$novoObjecto = str_pad($objecto, 10,"*", STR_PAD_LEFT );
echo $novoObjecto;

echo "<hr>";

$string = str_repeat("Sucesso!", 5);
echo $string;
echo "<hr>";

$mensagem = "Olá mundo";
echo strlen($mensagem);

echo "<hr>";


$texto = "A selecao de Angola será vencedora do can";
$novoTexto = str_replace("Angola", "Namibia", $texto);

echo $novoTexto ;

echo "<hr>";


echo strpos($texto, "copa");













