<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

// ISSET indica se uma variável existe
echo "ISSET => " ,isset($_GET['numero']) == TRUE ?  "verdadeiro" : "falso";
echo "<br>";
// Empty verifica se a variável esta vazia
echo "EMPTY => ", boolval(empty($_GET['numero'])) == TRUE ? "verdadeiro" : "falso";
echo "<br>";



$valor = $_GET["numero"];
if (isset($valor)){
    echo fatorial($valor);
    echo "<br>";
    
}


function fatorial($num){
    
    if ($num == 1){
        return 1;
    }
 else {
    $num *= fatorial ($num - 1);    
    }
    return $num;
}

