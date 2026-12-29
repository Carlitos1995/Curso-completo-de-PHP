 <?php
 /****** Escalares ***********/
 // String
 $nome = "Olá mundo";
 var_dump($nome);
 if(is_string($nome)):
 	echo "É uma string";
 else:
 	echo "Não é uma string";
 endif;

 echo "<hr>";

// int

 $idade = 27;
 var_dump($idade);
 if(is_int($idade)):
 	echo "É um inteiro";
 else:
 	echo "Não é inteiro";
 endif;

 echo "<hr>";


//float
 $altura = 27.99;
 var_dump($altura);
 if(is_float($altura)):
 	echo "É um float";
 else:
 	echo "Não é um float";
 endif;

 echo "<hr>";

 //boolean
 $admin = true;
 var_dump($admin);
 if(is_float($admin)):
 	echo "É um booleano";
 else:
 	echo "Não é um booleano";
 endif;

 echo "<hr>";


/*******************Compostos**************/
// array
$carros = array("Gol","Uno","Camaro",12,23.4,true);
var_dump($carros);
 if(is_float($carros)):
 	echo "É um array";
 else:
 	echo "Não é um array";
 endif;

 echo "<hr>";

 //object

 class Cliente {

 	public $nome;
 	public function atribuirNome($nome){
 		$this->$nome = $nome;
 	}
 }

 $cliente = new Cliente();
 $cliente->atribuirNome("Carlos Augusto Neto");
 var_dump($cliente);
 if(is_object($cliente)):
 	echo "É um objeto";
 else:
 	echo "Não é um objeto";
 endif;

 echo "<hr>";


 //********************* Especiais ************/
 //NULL
 $cidade = NULL;
 var_dump($cidade);

 // Resource
 



