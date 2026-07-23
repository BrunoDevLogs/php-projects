<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

// exemplo de criação de vários tipos de variável e o uso da função getType() 
// para conhecer o tipo utilizado na variável

//variável numerica inteira
echo "<br>"; // echo é um comando para exibir informações no navegador, pode exibir diversar
// informaçoes se separar os elementos com vírgula (,) como mostrado na linha abaixo.
echo "criando a variavel umNumeroInteiro e atribuindo o valor 254", "<br>";
$umNumeroInteiro = 254;
echo "o valor da variavel umNumeroInteiro é: ", $umNumeroInteiro, " e seu tipo é : ", gettype($umNumeroInteiro);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroOctal e atribuindo o valor 0254", "<br>";
$umNumeroOctal = 0234;
echo "o valor da variavel umNumeroOctal é: ", $umNumeroOctal, " e seu tipo é : ", gettype($umNumeroOctal);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroHexa e atribuindo o valor 0x254", "<br>";
$umNumeroHexa = 0x234;
echo "o valor da variavel umNumeroHexa é: ", $umNumeroHexa, " e seu tipo é : ", gettype($umNumeroHexa);
echo "<br>";

//variável numerica float
echo "<br>";
echo "criando a variavel umNumeroFloat e atribuindo o valor 254,56", "<br>";
$umNumeroFloat = 254.56;
echo "o valor da variavel umNumeroFlot é: ", $umNumeroFloat, " e seu tipo é : ", gettype($umNumeroFloat);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroFloatNC e atribuindo o valor 25456e-3", "<br>";
$umNumeroFloatNC = 25456e-3;
echo "o valor da variavel umNumeroFlot é: ", $umNumeroFloatNC, " e seu tipo é : ", gettype($umNumeroFloatNC);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroFloatNC2 e atribuindo o valor 25456e3", "<br>";
$umNumeroFloatNC2 = 25456e3;
echo "o valor da variavel umNumeroFlot é: ", $umNumeroFloatNC2, " e seu tipo é : ", gettype($umNumeroFloatNC2);
echo "<br>";

//variável numerica inteira negativo
echo "<br>";
echo "criando a variavel umNumeroInteiron e atribuindo o valor -254", "<br>";
$umNumeroInteiron = -254;
echo "o valor da variavel umNumeroInteiron é: ", $umNumeroInteiron, " e seu tipo é : ", gettype($umNumeroInteiron);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroOctaln e atribuindo o valor -0254", "<br>";
$umNumeroOctaln = -0234;
echo "o valor da variavel umNumeroOctaln é: ", $umNumeroOctaln, " e seu tipo é : ", gettype($umNumeroOctaln);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroHexan e atribuindo o valor -0x254", "<br>";
$umNumeroHexan = -0x234;
echo "o valor da variavel umNumeroHexan é: ", $umNumeroHexan, " e seu tipo é : ", gettype($umNumeroHexan);
echo "<br>";

//variável numerica float negativo
echo "<br>";
echo "criando a variavel umNumeroFloatn e atribuindo o valor -254,56", "<br>";
$umNumeroFloatn = -254.56;
echo "o valor da variavel umNumeroFlotn é: ", $umNumeroFloatn, " e seu tipo é : ", gettype($umNumeroFloatn);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroFloatNCn e atribuindo o valor -25456e-3", "<br>";
$umNumeroFloatNCn = -25456e-3;
echo "o valor da variavel umNumeroFlotNCn é: ", $umNumeroFloatNCn, " e seu tipo é : ", gettype($umNumeroFloatNCn);
echo "<br>";

echo "<br>";
echo "criando a variavel umNumeroFloatNC2n e atribuindo o valor -25456e3", "<br>";
$umNumeroFloatNC2n = -25456e3;
echo "o valor da variavel umNumeroFlotNC2n é: ", $umNumeroFloatNC2n, " e seu tipo é : ", gettype($umNumeroFloatNC2n);
echo "<br>";

// variavel string

echo "<br>";
echo "criando a variavel nomePessoa e atribuindo o valor João", "<br>";
$nomePessoa = "João";

echo "o valor da variavel nomePessoa é: ", $nomePessoa, " e seu tipo é : ", gettype($nomePessoa),"<br>";
echo "teste de processamento de variavel dentro da string usando aspas -> $nomePessoa", "<br>";
echo 'teste de processamento de variavel dentro da string usando apóstrofe -> $nomePessoa';
echo "<br>";

// variavel array
echo "<br>";
echo "criando o vetor nomes e atribuindo valores", "<br>";
$nomes = array("joão","maria","joaquina","paulo","samara");
echo "o valor do vetor nomes é: " ;
var_dump($nomes); // dump é comando para exibir os conteúdo de uma variavel
echo " e seu tipo é : ", gettype($nomes),"<br>";

echo "<br>";
echo "criando o vetor nomes e atribuindo chaves e valores", "<br>";
$nomes = array("nome1"=>"joão",
               "nome2"=>"maria",
               "nome3"=>"joaquina",
                1=>"paulo",
                2=>"samara");
echo "o valor do vetor nomes é: " ;
var_dump($nomes);
echo " e seu tipo é : ", gettype($nomes),"<br>";

echo "<hr>";
echo "conversão entre tipos - "," de float para integer <br>";
echo gettype($umNumeroFloat)," ", $umNumeroFloat," ", gettype((int)$umNumeroFloat)," ", (int) $umNumeroFloat, "<br> ";
echo "conversão entre tipos - "," de float para string <br>";
echo gettype($umNumeroFloat)," ", $umNumeroFloat," ", gettype((string)$umNumeroFloat)," ", (string) $umNumeroFloat, "<br> ";
echo "conversão entre tipos - "," de string para integer <br>";
echo gettype($nomePessoa)," ", $nomePessoa," ", gettype((int)$nomePessoa)," ", (int) $nomePessoa, "<br> ";
$umStringFloat = (string) $umNumeroFloatNC;
echo gettype($umStringFloat)," ", $umStringFloat," ", gettype((int)$umStringFloat)," ", (int) $umStringFloat, "<br> ";
echo "<hr>";
echo "conversão entre tipos - "," de boolean para integer <br>";
$varBooleana = TRUE;
echo gettype($varBooleana)," ", $varBooleana," ", gettype((int)$varBooleana)," ", (int) $varBooleana, "<br> ";
$varBooleana = FALSE;
echo gettype($varBooleana)," ", $varBooleana," ", gettype((int)$varBooleana)," ", (int) $varBooleana, "<br> ";

echo "conversão entre tipos - "," de boolean para string <br>";
$varBooleana = TRUE;
echo gettype($varBooleana)," ", $varBooleana," ", gettype((string)$varBooleana)," ", (string) $varBooleana, "<br> ";
$varBooleana = FALSE;
echo gettype($varBooleana)," ", $varBooleana," ", gettype((string)$varBooleana)," ", (string) $varBooleana, "<br> ";

?>