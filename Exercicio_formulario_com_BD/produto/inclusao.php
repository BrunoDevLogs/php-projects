<?php
      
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
            
            Código <input type="text" 
                        name="id" 
                        value=""> <br>
            Nome <input type="text" 
                        name="txtnome" 
                        value="">
            <br>
            Descrição <input type="text" 
                        name="txtdescricao" 
                        value=""> <br>
            Quantidade <input type="number" 
                             name="txtquantidade" 
                             value="">
            <br>
            <input type="submit" value="Salvar">           
            
        </form>
        
        <br>
        <a href="index.php">Voltar para o Menu</a>
    </body>
</html>
