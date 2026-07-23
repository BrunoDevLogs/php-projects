<?php
include_once '../../Model/Aluno.php';
session_start();
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

echo "<h2>", "Lista Alunos", "</h2>";

echo $_SESSION['mensagem'];
echo "<a href= ../../Controler/aluno.php?act=novo>Novo Aluno</a>";

echo "<table border='1'>";

echo " <tr>";
echo "<th>", "RA", "</th>";
echo "<th>", "Nome", "</th>";
echo "<th>", "Data Nasc.", "</th>";
echo "<th>", "Sexo", "</th>";
echo "<th>", "Mãe", "</th>";
echo "<th>", "Pai", "</th>";
echo "<th>Ação</th>";
echo "</tr>";

foreach ($_SESSION["ListaAlunos"] as $valor){
    
    $aluno = $valor;
    
    echo "<tr>";
    echo  "<td>", $aluno->getRa(), "</td>"; 
    echo  "<td>", $aluno->getNome(), "</td>"; 
    echo  "<td>", $aluno->getNascimento(), "</td>"; 
    echo  "<td>", $aluno->getSexo(), "</td>"; 
    echo  "<td>", $aluno->getMae(), "</td>"; 
    echo  "<td>", $aluno->getPai(), "</td>"; 
    $id = $aluno->getRa();
    echo "<td>","<a href=../../Controler/aluno.php?act=editar&id=$id>Editar</a>"," ";
    echo "<a href=../../Controler/aluno.php?act=detalhar&id=$id>Detalhar</a>", " ";
    echo "<a href=../../Controler/aluno.php?act=excluir&id=$id>Excluir</a>",  "</td>";
    echo "</tr>";
}

echo "</table>";
