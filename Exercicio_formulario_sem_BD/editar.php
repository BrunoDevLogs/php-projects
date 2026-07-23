<?php
session_start();
if (isset($_SESSION['matriz'])){
    $matriz = $_SESSION['matriz'];
    if(isset($_REQUEST['linha'])){
        $l = $_REQUEST['linha'];
        $linha = $matriz[$l];
        $nome = $linha['nome'];
        $sobrenome = $linha['sobrenome'];
    
        if (
                (isset($_REQUEST['txtnome']))
                &&
                (isset($_REQUEST['txtsobrenome']))
            )
        {
            $nome = $_REQUEST['txtnome'];
            $sobrenome = $_REQUEST['txtsobrenome'];
            $linha['nome'] = $nome;
            $linha['sobrenome'] = $sobrenome;
            $matriz[$l] = $linha;
            $_SESSION['matriz'] = $matriz;
            echo " Infomações atualizadas";
        }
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
        <form>
            <input type="hidden" 
                   name="linha" 
                   value="<?php echo $l ?>">
            Nome <input type="text" 
                        name="txtnome" 
                        value="<?php echo $nome ?>">
            <br>
            Sobrenome <input type="text" 
                             name="txtsobrenome" 
                             value="<?php echo $sobrenome ?>">
            <br>
            <input type="submit" value="Salvar">
        </form>
        
        <?php
        // put your code here
        ?>
        <a href="index.php">Voltar para o menu</a>
    </body>
</html>
