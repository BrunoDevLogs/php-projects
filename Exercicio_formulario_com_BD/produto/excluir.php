<?php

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
        // ver comentário em Editar.php
        $sql = "select * from produto where codigo_prod = '$id'";
        $consulta = $conexao->query($sql);
        if ($consulta->rowCount() == 1){
            $linha = $consulta->fetch();
            $nome = $linha['nome'];
            $descricao = $linha['DESCRICAO'];
            $qtd = $linha['QTD'];
            $codigo = $linha['codigo_prod'];
        }
        else{
            header("location: ./impressao.php");
        }
        
    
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
        <form method="get" action="executar_excluir.php">
            
            Código <input type="text" 
                        name="id" 
                        readonly="true"
                        value="<?php echo $codigo ?>"> <br>
            Nome <input type="text" 
                        name="txtnome"
                        readonly="true"
                        value="<?php echo $nome ?>">
            <br>
            Descrição <input type="text" 
                        name="txtdescricao"
                        readonly="true"
                        value="<?php echo $descricao ?>"> <br>
            Quantidade <input type="number" 
                             name="txtquantidade"
                             readonly="true"
                             value="<?php echo $qtd ?>">
            <br>
            
            <input type="submit" value="Deseja realmente excluir este registro? ">
        </form>
        
        <?php
        // put your code here
        ?>
        <a href="index.php">Voltar para o menu</a>
    </body>
</html>
