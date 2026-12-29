<?php
/*
	number_format
	round
	ceil
	floor
	rand
*/

$db = 12345.56;
$preco = number_format($db, 2, ",", ".");
echo "O valor do produto é  $preco";

echo "<hr>";

echo round(3.55);

echo "<hr>";

echo ceil(8.1);

echo "<hr>";

echo floor(8.90);

echo "<hr>";

echo rand(1,20);