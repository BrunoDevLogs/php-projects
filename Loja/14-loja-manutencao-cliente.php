<?php
if (isset($_REQUEST["op"]))
  $op = $_REQUEST["op"];
if (isset($_REQUEST["cpf"]))
  $cpf = $_REQUEST["cpf"];
if (isset($_REQUEST["nome"]))
  $nome = $_REQUEST["nome"];
if (isset($_REQUEST["telefone"]))
  $telefone = $_REQUEST["telefone"];
$sql = "";
if ($op == "I") {
  $sql = "INSERT INTO cliente (cpf, nome, telefone) ".
    "VALUES('$cpf', '$nome', '$telefone')";
}
else if ($op == "A") {
  $sql = "UPDATE cliente SET nome = '$nome', ".
    "telefone = '$telefone' WHERE cpf = '$cpf'";
}
else if ($op == "E") {
  $sql = "DELETE FROM cliente WHERE cpf = '$cpf'";  
}
if ($sql != "") {
  $conexao = mysqli_connect('localhost','root',
    '', 'loja') or die("ERRO: Sem conexão.");
  mysqli_query($conexao, $sql)
    or die("ERRO: A operação falhou: ". mysqli_error($conexao). 
    "<br>SQL:". $sql);
  mysqli_close($conexao);
}
?>
