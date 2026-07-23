<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
// este código, exclui a linha indicada da matriz, cria uma nova matriz cópia da anterior, 
// para anter a indicação das linhas de forma ordenada { 0, 1, 2, 3, 4 }
// assim não causa erro no programa impressao.php, pois este programa percorre a matriz utilizando
// um indice crescente iniciando em 0 e com acrescimo de um em um.
// se a matriz não for reordenada, quando chegar no elemento 1, por exempo, e ele não existir, 
// causará um erro na execução do programa de impressao. 


session_start();
if (isset($_REQUEST['linha']))
{ $linha = $_REQUEST['linha'];
    if (isset($_SESSION['matriz']))
    { $matriz = $_SESSION['matriz'];
      unset($matriz[$linha]); // elimina um elemento da matriz
      // para manter o vetor organizado, pode ser utilizada a solução 1, 
      // que está comentada ou a solução 2 que está mais abaixo.
      
      // solução 1
      // $aux = array(); // cria uma matriz auxilia vazia
      // foreach ($matriz as $value) { // preenche a matriz aux com o conteudo restante da matriz original para manter o indice continuo ( 0, 1,2,3,4,)
      //    array_push($aux, $value);
      // }
      // $_SESSION['matriz'] = $aux; // substitui, na sessao, a matriz antiga pela nova.
      
      // solução 2
      
      $matriz = array_values($matriz); // reorganiza os indice da matriz.
      
      $_SESSION['matriz'] = $matriz;
      header("Location: ./index.php");
    }
    else {
        header("Location: ./index.php");
    }
}
else {
    header("Location: ./index.php");
}
