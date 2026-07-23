<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

session_start();
echo "<link type='text/css' rel='stylesheet' href='css.css'/>";
// determima se famtriz existe ou se tem algum lemento nela (sizeof() > 0)
if ((isset($_SESSION['matriz'])) && ( sizeof($_SESSION['matriz']) > 0) ){
    $matriz = $_SESSION['matriz'];
    echo "<table>";
    echo "<tr><th>Indice</th><th>Nome</th><th>Sobrenome</th><th>Ação</th></tr>";
    for($indice = 0; $indice < sizeof($matriz); $indice++){
        $linha = $matriz[$indice];
        if ($indice % 2 == 0){
            echo "<tr class='par'>";
        }
        else {
            echo "<tr class='impar'>";
        }
        
        echo "<td>";
        echo $indice;
        echo "</td><td>";
        echo  $linha['nome'];
        echo "</td><td>";
        echo $linha['sobrenome'] ;
        echo "</td><td>";
        echo "<a href='editar.php?linha=$indice'> Editar</a>"; 
        echo "<a href='excluir.php?linha=$indice'> Excluir</a>"; 
        echo "</td></tr>";
    }
    echo "<table>";
}
else{ // matriz não existe ou está vazia
    echo "Nenhum dado para exibir <br>";
    
}
echo "<a href='index.php'>Voltar para o Menu</a>";
