<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

// exemplo de criação de constante e o uso da função getType() 
// para conhecer o tipo utilizado na variável

echo "Constantes","<br>";

define("cidade", "Bragança Paulista");
const estado = "São Paulo";

echo "acessando as constantes usando os nome em minúsculo","<br>";
echo "cidade => ", cidade, " TIPO => ", gettype(cidade),"<br>";
echo "estado => ", estado," TIPO => ", gettype(estado),"<br>";
echo "Atenção: usando const ou define, não usar o simbolo $ no nome pois, não é uma variável";

