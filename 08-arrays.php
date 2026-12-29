<?php
// Arrays numéricos

$carros = array(1=>"BMW",2=>"CAMARO",3=>"STArlect");
$carros [] = "Nissam"; 
$carros [12] = "V8"; 
echo $carros[12];
echo "<br>";
//print($carros);

$motas = array();
$motas[] = "Yamaha";
$motas[] = "Honda";
$motas[5] = "suzuki";
echo $motas[5];

echo "<br>";

$clientes = ["Carlos","Calili","Debola"];
print_r($clientes);
echo "<hr>  ";

//Aula09

//count
//echo count($motas);
$totalClientes = count($motas);
echo $totalClientes;
echo "<br>";

// Foreach

foreach ($carros as $valor) {
	echo $valor."<br>";
}
echo "<hr>  ";

// Arrays associativos
$pessoa = array("nome" => "Rodrigo", "idade" => 23, "altura" => 1.75);
$pessoa["cidade"] = "Lobito";
//print_r($pessoa);
//echo $pessoa["nome"];

foreach ($pessoa as $indice => $valor) {
	echo $indice.":".$valor."<br>";
}


echo "<hr>  ";
// Arrays multidimensionais
$times = array("cariocas"=>array("campeao" =>" vasco","vice" => "Flamengo","terceiro"=>"botafogo"),"paulistas"=> array("sao paulo","palmeiras","botafogo"),"baianos"=> array("bahia","vitoria","itabuna")
);

echo $times["paulistas"][1];
echo "<br>";

foreach ($times["cariocas"] as $indice => $valor) {
	echo $indice.":".$valor."<br>";
}




