<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

echo "Exemplo da estrutura do SWITCH","<br>";
echo "Digite um valor entre 0 e 10","<br>";
echo "o comando responderá com as frase: ","<br>";
echo "Muito pouco, para valores menores que 6 <br>";
echo "Razoável, para valores maiores ou igual a 6 e menores que 8 <br>";
echo "Muito bom, para valores maiores ou igual a 8 <br>";
echo "<form>";
echo "Número: <input type='number' value='' name='numero'> <br>";
echo "<input type='submit' value='Enviar'> <br>";
echo "</form>";

if (    ( isset($_GET["numero"]))  
     && (!empty($_GET["numero"]))
    ){ 
    $valor = $_GET["numero"];
    switch ($valor){
        case 0:
        case 1:
        case 2:
        case 3:
        case 4:
        case 5:
            echo "Muito Pouco!";
            break;
        case 6:
        case 7:
            echo "Razoável!";
            break;
        case 8:
        case 9:
        case 10:
            echo "Muito Bom!";
            break;
        default :
            echo "Número não considerado!";
            break;
    }
    
}
