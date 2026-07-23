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
        <form method="get" action="resposta.php">
            <label>Nome: </label>
            <input type="text" name="txtNome" value="">
            <br>
            <input type="submit" value="Enviar Nome">
        </form>
        <form method ="post" action ="resposta.php">
            <label>Sobrenome: </label>
            <input type="text" 
                   name="txtSobreNome" value="">
            <br>
            <input type="submit" 
                   value="Enviar Sobrenome">
        </form>
        <a href="AnoBissexto.php">Ano Bissexto</a>
    </body>
</html>
