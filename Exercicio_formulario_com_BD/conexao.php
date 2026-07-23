<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
// define constantes para uso da conexão com o BD

define("dsn", 'mysql:host=localhost;dbname=Exercicio'); // dados do servidor e DB que será usado
// substitua mysql: na linha acima por outro valor que indique o servidor de DB que será utilizado
define("username" , 'root'); // nome do usuário do BD
define("password", ''); // senha do usuario do BD

try { // area de código protegido
    //estabelece a conexão e cria um  objeto para mantê-la
    $conexao = new PDO(dsn, username, password); 
    // indica par ao PDO exibir as mensagem de erro
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch ( PDOException $e )
{// caso um erro ocorra na conexao, sera captirado em $e
  echo 'Erro ao conectar com o MySQL: ' . $e->getMessage();
}
