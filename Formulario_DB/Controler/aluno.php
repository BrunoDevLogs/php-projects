<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$acao = $_GET["act"];
if($acao == null){ 
    $acao = $_POST["act"];
}

include '../Model/BancoDados.php';
include "../Model/Aluno.php";
$conn = new BancoDados();
$erro = $conn->AbrirConexao("root", "", "BD_PHP2");
session_start();
switch ($acao){
    case "index":
        $conn->SetSelect("*", "alunos","");
        $conn->ExecSelect();
        $Dados = $conn->GetDataSet();
        $ListaAlunos = array();
        while ($Registro = $Dados->fetch_assoc()){
            $aluno = new Aluno();
            $aluno->setMae($Registro['mae']);
            $aluno->setNascimento($Registro['nascimento']);
            $aluno->setNome($Registro['nome']);
            $aluno->setPai($Registro['pai']);
            $aluno->setRa($Registro['RA']);
            $aluno->setSexo($Registro['sexo']);
            array_push($ListaAlunos,$aluno);
        }
        $_SESSION['ListaAlunos'] = $ListaAlunos;
        header('Location:../View/aluno/' . $acao . '.php');
        break;
    case "detalhar": 
        $conn->SetSelect("*", "alunos","");
        $conn->SetCondicao("ra = " . $_GET["id"]);
        $conn->ExecSelect();
        $Dados = $conn->GetDataSet();
        $ListaAlunos = array();
        while ($Registro = $Dados->fetch_assoc()){
            $aluno = new Aluno();
            $aluno->setMae($Registro['mae']);
            $aluno->setNascimento($Registro['nascimento']);
            $aluno->setNome($Registro['nome']);
            $aluno->setPai($Registro['pai']);
            $aluno->setRa($Registro['RA']);
            $aluno->setSexo($Registro['sexo']);
            array_push($ListaAlunos,$aluno);
        }
        $_SESSION['Aluno'] = $aluno;
        header('Location:../View/aluno/' . $acao . '.php');
        
        break;
    case "excluir": 
        $conn->SetSelect("*", "alunos","");
        $conn->SetCondicao("ra = " . $_GET["id"]);
        $conn->ExecSelect();
        $Dados = $conn->GetDataSet();
        $ListaAlunos = array();
        while ($Registro = $Dados->fetch_assoc()){
            $aluno = new Aluno();
            $aluno->setMae($Registro['mae']);
            $aluno->setNascimento($Registro['nascimento']);
            $aluno->setNome($Registro['nome']);
            $aluno->setPai($Registro['pai']);
            $aluno->setRa($Registro['RA']);
            $aluno->setSexo($Registro['sexo']);
            array_push($ListaAlunos,$aluno);
        }
        $_SESSION['Aluno'] = $aluno;
        header('Location:../View/aluno/' . $acao . '.php');
        
        break;
    case "conf_exclusao": 
        $conn->SetDelete("alunos");
        $conn->SetCondicao("ra = " . $_GET["id"]);
        $resultado = $conn->ExecComando();
        $_SESSION['Aluno']="";
        $_SESSION['mensagem'] = "Número de registros processados $resultado";
        header('Location:../View/aluno/excluir.php');
    case "novo": 
        $aluno = new Aluno();
        $aluno->setRa(1);
        $_SESSION['Aluno'] = $aluno;
        header('Location:../View/aluno/novo.php');    
    case "novo_salvar": 
        $aluno = new Aluno();
        $aluno->setMae($_POST['mae']);
        $aluno->setNascimento($_POST['nasc']);
        $aluno->setNome($_POST['nome']);
        $aluno->setPai($_POST['pai']);
        $aluno->setRa($_POST['RA']);
        $aluno->setSexo($_POST['sexo']);
        $conn->SetInsert("ra,nome,nascimento,sexo,mae,pai", $aluno->getRa() .",". $aluno->getNome() .",".$aluno->getNascimento().",".$aluno->getSexo().",".$aluno->getMae().",".$aluno->getPai(), "alunos");
        $resultado = $conn->ExecComando();
        $_SESSION['mensagem'] = "Número de registros processados $resultado";
        header('Location:../View/aluno/index.php');        
    default:
        break;
        
}
        
