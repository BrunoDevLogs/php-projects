<?php
    include "../conexao.php";
    $sql_pessoa = " select * from pessoa";
    $sql_produto = "select * from produto";
    $consulta_pessoa = $conexao->query($sql_pessoa);
    $consulta_produto = $conexao->query($sql_produto);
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
        <form method="get" action="salvar_inclusao.php">
            
            Pessoa <select name="id_pessoa">
                <?php
                while ($linha = $consulta_pessoa->fetch()){
                    echo "<option value='".$linha['id']."'>".$linha['nome']."</option>";
                }
                ?>
                
                   </select><br>
            Produto <select name="id_produto">
                <?php
                while ($linha = $consulta_produto->fetch()){
                    echo "<option value='".$linha['codigo_prod']."'>".$linha['nome']."</option>";
                }
                ?>
                
                   </select><br>
            
            Quantidade <input type="number" 
                             name="txtquantidade" 
                             value="">
            <br>
            <input type="submit" value="Salvar">           
            
        </form>
        
        <br>
        <a href="..\index.php">Voltar para o Menu</a>
    </body>
</html>
