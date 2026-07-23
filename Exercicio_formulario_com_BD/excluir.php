<?php

include './conexao.php';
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

    if(isset($_REQUEST['linha'])){
        $l = $_REQUEST['linha'];
        // ver comentário em Editar.php
        $sql = "select * from pessoa where id = $l";
        $consulta = $conexao->query($sql);
        if ($consulta->rowCount() == 1){
            $linha = $consulta->fetch();
            $nome = $linha['nome'];
            $sobrenome = $linha['sobrenome'];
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
            <input type="hidden" 
                   name="linha" 
                   value="<?php echo $l ?>">
            Nome <input type="text" 
                        name="txtnome" 
                        readonly="true"
                        value="<?php echo $nome ?>">
            <br>
            Sobrenome <input type="text" 
                             name="txtsobrenome" 
                             readonly="true"
                             value="<?php echo $sobrenome ?>">
            <br>
            <input type="submit" value="Deseja realmente excluir este registro? ">
        </form>
        
        <?php
        // put your code here
        ?>
        <a href="index.php">Voltar para o menu</a>
    </body>
</html>
