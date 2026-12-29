<?php

//is_array($array) verifica se uma determinada variavel é um array

$nomes = array("Rodrigo","Felipe","Maria","José");

if(is_array($nomes)):
	echo "é um array";
else:
	echo "nao é um array";
endif;

echo "<br>";
echo "<hr>";

//in_array($valor, &array) verifica se o valor existe em alguma posicao do array

 $nomes = array("Rodrigo","Felipe","Maria","José");
if(in_array("Rodrigo", $nomes)): 
	echo "Existe no array";
else:
	echo "Não existe";
endif;

echo "<br>";
echo "<hr>";

//array_keys($array) retorna um novo array com a chave do array passado.
 $nomes = array("primo"=>"Rodrigo","vizinho"=>"Felipe","Mae"=>"Maria","pai"=>"José");
 $keys = array_keys($nomes);
 print_r($keys);

 echo "<br>";
echo "<hr>";

 //array_values($Array) retorna um novo array
  $nomes = array("primo"=>"Rodrigo","vizinho"=>"Felipe","Mae"=>"Maria","pai"=>"José");
 $values = array_values($nomes);
 print_r($values);

echo "<br>";
echo "<hr>";

//array_merge($array1,$array2) pode agregar o conteudo de dois arrays.

 $carros = array("Camaro","Uno","Gol");
 $motos = array("Pop100","50cc","cb1000");

 $veiculos = array_merge( $carros, $motos);

print_r( $veiculos);
echo "<br>";
echo "<hr>";

//array_pop($array) apaga a ultima posicao do array

 $carros = array("Camaro","Uno","Gol");
 print_r($carros);
 echo "<br>";
 echo array_pop( $carros );
 echo "<br>";
 print_r($carros);

 echo "<br>";
echo "<hr>";

 //array_shift($array) apaga a primeira posicao do array

  $carros = array("Camaro","Uno","Gol");
 print_r($carros);
 echo "<br>";
 echo "<hr>";


 //array_unshift que adiciona um ou mais elemento no inicio do array.

 $frutas = array("Uva","Laranja","Maça");
 print_r($frutas);
 echo array_unshift($frutas,"Manga","Acerola","Morango");
 echo "<br>";
 print_r($frutas);
echo "<br>";
 echo "<hr>";
 //array_push adiciona elementos no final do array

 $frutas = array("Uva","Laranja","Maça");
 print_r($frutas);
 echo array_push($frutas,"Manga","Acerola","Morango");
 echo "<br>";
 print_r($frutas);
echo "<br>";
 echo "<hr>";


 //array_combine junta dois arrays

 $keys = array("Campeao","Vice","Terceiro");
 $values = array("Vasco","Flamengo","Botafogo");

 $equipas = array_combine( $keys,  $values);

 print_r($equipas);

 echo "<br>";
 echo "<hr>";


//array_sum

$soma = array(5,7,10,8);
echo array_sum($soma);
 echo "<br>";
 echo "<hr>";

//explode serve para transformar uma string em um array.

$data = "18/05/2019";
$novaData = explode('/', $data);
print_r($novaData);
echo "<br>";

$frase = "Carlos Augusto Dos Sntos Neto";

$array = explode(" ", $frase);

print_r($array);
 echo "<br>";
 echo "<hr>";

//implode fas o contrario ele transforma um array em uma string.

$nomes = array("Rodrigo", "carlos", "Neusa", "Talita");

$string = implode(",", $nomes);

echo $string;








