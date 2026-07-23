<?php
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

    if(isset($_REQUEST['id'])){
        $id = $_REQUEST['id'];
        // comando sql para selecionar algum registro
        $sql = "select * from produto where  codigo_prod = '$id'";
        // comando para executar a consulta
        $consulta = $conexao->query($sql);
        // teste para verificar se apenas um registro foi optido
        // se mais de um for obtido, será retornado par aa tela de impressao.
        if ($consulta->rowCount() == 1){
            $linha = $consulta->fetch();
            $codigo = $linha['codigo_prod'];
            $nome = $linha['nome'];
            $qtd = $linha['QTD'];
            $descricao = $linha['DESCRICAO'];
            
        }
        else{
            header("Location: ./impressao.php");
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
        <form method="get" action="salvar_edicao.php">
            
            Código <input type="text" 
                        name="id" 
                        readonly="true"
                        value="<?php echo $codigo ?>"> <br>
            Nome <input type="text" 
                        name="txtnome" 
                        value="<?php echo $nome ?>">
            <br>
            Descrição <input type="text" 
                        name="txtdescricao" 
                        value="<?php echo $descricao ?>"> <br>
            Quantidade <input type="number" 
                             name="txtquantidade" 
                             value="<?php echo $qtd ?>">
            <br>
            <input type="submit" value="Salvar">
        </form>
        
        <?php
        // put your code here
        ?>
        <a href="..\index.php">Voltar para o menu</a>
    </body>
</html>
