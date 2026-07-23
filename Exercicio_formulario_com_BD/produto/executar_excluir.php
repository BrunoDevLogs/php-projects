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

include '../conexao.php';
/*
define("dsn", 'mysql:host=localhost;dbname=Exercicio');
define("username" , 'root');
define("password", '');
    try {
        $conexao = new PDO(dsn, username, password); 
        $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    }
    catch ( PDOException $e )
    {
      echo 'Erro ao conectar com o MySQL: ' . $e->getMessage();
    }
 * 
 */

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];
        // comando para excluir um registro
        $sql = "delete from produto where codigo_prod = '$id'";
        // ordem de execução do comando.
        $consulta = $conexao->query($sql);
        
    }
    header("location: impressao.php");