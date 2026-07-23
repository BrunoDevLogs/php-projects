<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$a = array();
$b = array("nome" => "joaquim","sobrenome" => "silva");
array_push($a, $b);
$b = array("nome" => "Maria","sobrenome" => "Joaquina");
array_push($a, $b);

var_dump ($a);

echo $a[1]["nome"], " ";
echo $a[1]["sobrenome"], "<br>";

echo $a[0]["nome"], " ";
echo $a[0]["sobrenome"], "<br>";