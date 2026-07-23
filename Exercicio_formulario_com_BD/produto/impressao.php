<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include "../conexao.php";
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

echo "<link type='text/css' rel='stylesheet' href='../css.css'/>";
// comando sql para listar todos os dados da tabela
$sql = "select * from produto";
// execuçào do comando e obteção do objeto para percorrer os dados obtidos
$consulta = $conexao->query($sql);
// se um ou mais registro são retornados, então exibi os dados
if ($consulta->rowCount() > 0 ){
    
    echo "<table>";
    echo "<tr><th>Código</th><th>Nome</th><th>Descrição</th><th>Quantidade</th><th>Ação</th></tr>";
    $indice = 0;
    // fetch() dá acesso a um registro da estrutura retornada na consulta
    // $linha representa este registro
    while ( $linha = $consulta->fetch()){
        
        if (++$indice % 2 == 0){
            echo "<tr class='par'>";
        }
        else {
            echo "<tr class='impar'>";
        }
        
        echo "<td>";
        // Aceso a informação "ID" da tabela
        echo $linha["codigo_prod"];
        echo "</td><td>";
        // Aceso a informação "NOME" da tabela
        echo  $linha['nome'];
        echo "</td><td>";
        // Aceso a informação "SOBRENOME" da tabela
        echo $linha['DESCRICAO'] ;
        echo "</td><td>";
        echo $linha['QTD'] ;
        echo "</td><td>";
        echo "<a href='editar.php?id=". $linha["codigo_prod"] . "'> Editar</a>"; 
        echo "<a href='excluir.php?id=" . $linha["codigo_prod"] ."'> Excluir</a>"; 
        echo "</td></tr>";
    }
    echo "<table>";
}
else{ // matriz não existe ou está vazia
    echo "Nenhum dado para exibir <br>";
    
}
$conexao = null;
echo "<a href='index.php'>Voltar para o Menu</a>";
