<?php
session_start();
include '..\..\Model\Aluno.php';
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$aluno = new Aluno();
$aluno = $_SESSION['Aluno'];


echo "<form action ='../../Controler/aluno.php?act=novo_salvar' method='post'>";
echo "<label>RA:</label> <input type='text' required='true' name='RA' value='' ><br>";
echo   "  <label>Nome:</label><input type='text' required='true' name='nome' value=''><br>";
echo  "  <label>Data Nascimento:</label><input type='date' required='true' name='nasc' value=''><br>";
echo  "  <label>Sexo:</label><input type='text' required='true' name='sexo' value=''><br>";
echo  "  <label>Nome da Mãe:</label><input type='text'  name='mae' value=''><br>";
echo  "  <label>Nome do Pai:</label><input type='text'  name='pai' value=''><br>";
echo  "  <input type='submit' value='Salvar'>";
    
    
echo "</form>";
