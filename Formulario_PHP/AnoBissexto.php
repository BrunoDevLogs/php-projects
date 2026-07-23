<?php
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

?>
<html>
    <body>
        <?php
         echo $_SERVER["REQUEST_METHOD"], "<BR>";
        ?>
        <form method="get" action="calcula.php">
            <label>Ano:</label>
            <input type="text" name="txtAno" value ="">
            <br>
            <input type="submit" value="Verificar">
                
        </form>        
    </body>
</html>


