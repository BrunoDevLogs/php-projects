<?php

function nome ($par1 = 0, $par2 ){
    return TRUE; 
 }
 
 function perimetro_circ($raio=1){
     return 2 * pi() * $raio;
 }
 
 function fatorial ($numero = 1){
    if ($numero == 1){
        $resultado = 1;
    }
    else {
        $resultado = $numero * fatorial($numero - 1);
    }
    return $resultado;
  }
  
  function tabuada($tabuada = 1){
      $indice = 1;
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      echo "$indice x $tabuada = " . ($tabuada * $indice++), "<br>";
      
      
  }
  
  
  
  if((isset($_REQUEST["numero"]) ) && (!empty($_REQUEST["NUMERO"])))
     {
        $num1 = $_REQUEST["numero"];
     }
  else 
     {
        $num1 = 1;
     }
echo "<form method= 'get'>";
echo "Qual o fatorial você quer calcular?";
echo "<input type='number' name = 'numero' value = ''>";
echo "<br>","<input type='submit' value='calcular'>";
echo "</form>";
echo " fatorial de $num1 = " ,fatorial($num1);

echo "<br>";


  if((isset($_REQUEST["r"]) ) && (!empty($_REQUEST["r"])))
     {
        $r = $_REQUEST["r"];
     }
  else 
     {
        $r = 1;
     }

echo "<form method= 'get'>";
echo "Qual o raio da circunferência?";
echo "<input type='number' name = 'r' value = ''>";
echo "<br>","<input type='submit' value='calcular'>";
echo "</form>";
echo "perímero para raio $r  = " ,  perimetro_circ($r);

echo "<br>";

  if((isset($_REQUEST["t"]) ) && (!empty($_REQUEST["t"])))
     {
        $t = $_REQUEST["t"];
     }
  else 
     {
        $t = 0;
     }

echo "<form method= 'get'>";
echo "Qual a tabuada?";
echo "<input type='number' name = 't' value = ''>";
echo "<br>","<input type='submit' value='calcular'>";
echo "</form>";
echo "a tabuada de $t  <br>" ;
tabuada($t);
