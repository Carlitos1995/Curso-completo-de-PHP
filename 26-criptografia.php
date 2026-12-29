<?php
$senha = "123456";

// O base64 permite criptografar e discriptografar
$novasenha = base64_encode($senha);
echo "base64".$novasenha."<br>";
echo "	Sua senha é:".base64_decode($novasenha);

echo "<hr>";

// 0 MD5 e o Sha1 só permitido criptografar

echo "Md5: ". md5($senha)."<br>";
echo "Sha1: ". sha1($senha);


//Criação de senhas seguras

/*
$options = [
	'cost' => 10,
];

*/
$senha_db= '7c4a8d09ca3762af61e59520943dc26494f8941b';


if(password_verify($senha, $senha_db)):
	echo "Senha válida";
else:
	echo "Senha invalida";
endif;


  


