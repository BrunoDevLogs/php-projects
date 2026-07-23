<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$data = $_GET["txtAno"];
echo "A data $data é uma ";
$vetor = explode("/",$data);
$dia = $vetor[0];
$mes = $vetor[1];
$ano = $vetor[2];

$divide4 = ($ano % 4) == 0 ? true: false;
$divide100 = ($ano % 100) == 0 ? true: false;
$divide400 = ($ano % 400) == 0 ? true: false;

    if ($mes == 1 || $mes == 3 || $mes == 5 || $mes == 7 || $mes == 8 || $mes == 10 || $mes == 12)
        {
            if ($dia < 32)
            {
                echo "Data Válida";
            }
            else
            {
                echo "Data Inválida";
            }
        }
    elseif ($mes == 4 || $mes == 6 || $mes == 9 || $mes == 11 )
        {
           if ($dia < 31)
           {
              echo "Data Válida";
           }
           else
           {
              echo "Data Inválida";
           }
        } 
    else 
        {
            If ($divide4 && ($divide400 || !$divide100))
            {
                if($dia < 30)
                {
                    echo "Data Válida";
                }
                else 
                {
                    echo "Data Inválida";
                }
            }
            else 
            {
                if ($dia < 29)
                {
                    echo "Data Válida";
                }
                else
                {
                    echo "Data Inválida";
                }
            }
        }

/*
echo "<br>";
echo $data,"<br>",  $dia,"<br>", $mes,"<br>",  $ano, "<br>";
print_r($vetor);
echo "<br>";

print ($ano % 100 . "<br>");
print ($ano % 400 . "<br>");
print ($ano % 4 . "<br>");
*/