<?php
if (isset($_REQUEST["cpf"]))
  $cpf = $_REQUEST["cpf"];
$sql = "SELECT nome, telefone FROM cliente WHERE cpf = '$cpf'";  
$conexao = mysqli_connect('localhost','root',
  '', 'loja') or die("ERRO: Sem conexão.");
$res = mysqli_query($conexao, $sql)
  or die("ERRO: A inclusão falhou: ". mysqli_error($conexao). 
  "<br>SQL:". $sql);
if ($campo = mysqli_fetch_array($res)) {
  echo $campo["nome"]. ";". $campo["telefone"];
}
mysqli_free_result($res); 
mysqli_close($conexao);
?>
