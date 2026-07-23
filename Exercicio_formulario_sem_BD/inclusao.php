<?php
  session_start();
  if (isset($_SESSION['matriz'])){
      $matriz = $_SESSION['matriz'];
  }
  else{
      $matriz = array();
  }
  if (isset($_REQUEST['txtnome'])){
      $nome = $_REQUEST['txtnome'];
  }
  if (isset($_REQUEST['txtsobrenome'])){
      $sobrenome = $_REQUEST['txtsobrenome'];
  }
  if ((isset($nome)) && (isset($sobrenome))){
      $aux = array("nome"=>$nome,"sobrenome"=>$sobrenome);
      array_push($matriz, $aux);
      $_SESSION['matriz'] = $matriz;
  }
      
?>

<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <form>
            Nome: <input type="text" 
                         name="txtnome" 
                         value="">
            <br>
            Sobrenome: <input type="text" 
                         name="txtsobrenome" 
                         value="">
            <br>
            <input type="submit" 
                   value="Salvar">
           
            
        </form>
        
        <br>
        <a href="index.php">Voltar para o Menu</a>
    </body>
</html>
