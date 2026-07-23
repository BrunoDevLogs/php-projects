<?php
// comentário de uma linha.

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$metodoUsado = $_SERVER["REQUEST_METHOD"];
echo $metodoUsado , "<br>";

if ($metodoUsado == "GET"){
    echo "Olá," . $_GET['txtNome'];
}
if ($metodoUsado == "POST"){
   print( "Olá," . $_POST['txtSobreNome']); 
}
