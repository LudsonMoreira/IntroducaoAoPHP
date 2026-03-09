<?php
echo "Bem-vindo ao meu primeiro programa PHP: \n";
$nome = "Ludson";
$idade = 25;
echo "Meu nome é " . $nome . " e eu tenho " . $idade . " anos de idade!\n";
echo "Me conte um pouco sobre você: \n";
$nome_visitante = readline("Digite seu nome: ");
$idade_visitante = readline("Digite a sua idade: ");
echo "Olá " . $nome_visitante . ", que bom ter você aqui!\n";
$user = readline("Digite o seu usuário para entrar: ");
$pass = readline("Digite sua senha: ");
if($user == "admin" && $pass == 123){
  echo "Tudo certo com o seu login " . $nome_visitante . "!";
}else{
  echo "Usuário ou senha incorretos!";
}