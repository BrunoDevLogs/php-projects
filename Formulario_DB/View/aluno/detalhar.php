<?php
include_once '../../Model/Aluno.php';
session_start();
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

echo "<h2>", "Detalhe do Aluno", "</h2>";




echo "<table border='1'>";

echo " <tr>";
echo "<th>", "RA", "</th>";
echo "<th>", "Nome", "</th>";
echo "<th>", "Data Nasc.", "</th>";
echo "<th>", "Sexo", "</th>";
echo "<th>", "Mãe", "</th>";
echo "<th>", "Pai", "</th>";

echo "</tr>";

$aluno = $_SESSION["Aluno"];
    echo "<tr>";
    echo  "<td>", $aluno->getRa(), "</td>"; 
    echo  "<td>", $aluno->getNome(), "</td>"; 
    echo  "<td>", $aluno->getNascimento(), "</td>"; 
    echo  "<td>", $aluno->getSexo(), "</td>"; 
    echo  "<td>", $aluno->getMae(), "</td>"; 
    echo  "<td>", $aluno->getPai(), "</td>"; 
    echo "</tr>";
echo "</table>";

echo "<a href=../../Controler/aluno.php?act=index>Voltar para Lista de Alunos</a>";