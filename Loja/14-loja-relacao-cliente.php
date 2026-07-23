<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Loja >> Clientes</title>

    <!-- Bootstrap -->
    <!-- Versão mais recente e minimizada da folha de estilos -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Tema opcional -->
    <link rel="stylesheet" href="css/bootstrap-theme.min.css">

    <!-- Versão mais recente e minimizada do JQuery e do Boostrap -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
  </head>
  <body>
    <!-- Barra de navegação -->
    <nav class="navbar navbar-inverse" role="navigation">
      <div class="container-fluid">
	<div class="navbar-header">
	  <a class="navbar-brand" href="#">Loja >> Clientes</a>
        </div>
        <div>
          <ul class="nav navbar-nav navbar-right">
            <li><a href="14-loja-principal.php">Início</a></li>
            <li><a href="14-loja-relacao-cliente.php">Clientes</a></li>
            <li><a href="#">Produtos</a></li>
            <li><a href="#">Pedidos</a></li>
            <li><a href="#">Ajuda</a></li>
          </ul>
        </div>
      </div>
    </nav>
	
    <!-- Conteúdo -->
    <div id="main" class="container-fluid">
      <div id="top" class="row">
        <div class="col-md-6">
          <h3>Clientes</h3>
	</div>
	<div class="col-md-3">
          <button data-toggle="modal" data-target="#dialogo-editar" data-op="I" data-cpf="" class="btn btn-primary btn-xs pull-right h2">Novo cliente...</button>
        </div>
      </div>	  
      <div id="tabela-clientes" class="table-responsive col-md-9">
        <table class="table table-striped" cellspacing="0" cellpadding="0">
          <thead>
            <tr>
              <th class="actions">Ações</th>
	      <th>CPF</th>
              <th>Nome</th>
	      <th>Telefone</th>
            </tr>
          </thead>
	  <tbody>
	    <?php
	    $conexao = mysqli_connect('localhost', 'root',
              '', 'loja') or die("ERRO: Sem conexão.");
            $sql = "SELECT cpf, nome, telefone FROM cliente";
            $res = mysqli_query($conexao, $sql)
              or die("A consulta falhou: ".
              mysqli_error($conexao). "<br>SQL:". $sql);
            while ($campo = mysqli_fetch_array($res)) {
  	    ?>
            <tr>
              <td class="actions">
                <button class="btn btn-warning btn-xs" href="#" data-toggle="modal" data-target="#dialogo-editar" data-cpf="<?php echo $campo["cpf"]; ?>" data-op='A'>Editar</button>
                <button class="btn btn-danger btn-xs"  href="#" data-toggle="modal" data-target="#dialogo-excluir" data-cpf="<?php echo $campo["cpf"]; ?>">Excluir</button>
              </td>
              <td><?php echo $campo["cpf"]; ?></td>
              <td><?php echo $campo["nome"]; ?></td>
              <td><?php echo $campo["telefone"]; ?></td>
            </tr>
            <?php
	    }
	    mysqli_free_result($res); 
            mysqli_close($conexao);
	    ?>
          </tbody>
        </table>
      </div>
	  
      <!-- Caixa de diálogo para exclusão -->
      <div class="modal fade" id="dialogo-excluir" tabindex="-1" role="dialog" aria-labelledby="modalLabel">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="modalLabel">Excluir</h4>
            </div>
            <div class="modal-body">Deseja realmente apagar este cliente? </div>
            <div class="modal-footer">
              <button id="confirmar" class="btn btn-primary">Sim</button>
	      <button id="cancelar" class="btn btn-default" data-dismiss="modal">Não</button>
            </div>
          </div>
        </div>
      </div>
      <script type="text/javascript">
      $('#dialogo-excluir').on('shown.bs.modal', function (evento) {
        var botao = $(evento.relatedTarget);
        var cpf = botao.data('cpf');
        var janela = $(this);
        janela.find('#confirmar').attr('onclick', 'excluir ("' + cpf + '");');
      });
	  
      function excluir(cpf){
        $.ajax({
          type: "POST",
          url: "14-loja-manutencao-cliente.php",
          data: "op=E&cpf=" + cpf,
          success: function(texto){
            if (texto != '')
  	      alert(texto);
	    $("#dialogo-excluir .close").click();
            $('#tabela-clientes').load('14-loja-relacao-cliente.php #tabela-clientes');			
          }
        });
      }
      </script>
	  
      <!-- Formulário para edição -->
      <div class="modal fade" id="dialogo-editar" tabindex="-1" role="dialog" aria-labelledby="modalLabel">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
              <h4 class="modal-title" id="modalLabel">Edição</h4>
            </div>
	    <form id="formulario-cliente" action="14-loja-manutencao-cliente.php">
	      <input type="hidden" id="op" value="I">
              <div class="modal-body">
 	        <div class="input-group">
                  <span class="input-group-addon">CPF: </span>
                  <input type="text" class="form-control" placeholder="Digite o CPF do cliente" id="cpf">
                </div>
	  
	        <br />
		 
	        <div class="input-group">
                  <span class="input-group-addon">Nome: </span>
                  <input type="text" class="form-control" placeholder="Digite o nome do cliente" id="nome">
                </div>
	  
	        <br />
	  
	        <div class="input-group">
                  <span class="input-group-addon">Telefone: </span>
                  <input type="text" class="form-control" placeholder="Digite o telefone do cliente" id="telefone">
                </div>
      	      </div>
              <div class="modal-footer">
                <button id="salvar" type="submit" class="btn btn-primary">Salvar</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
              </div>
	    </form>
          </div>
        </div>
      </div>
      <script type="text/javascript">
      $('#dialogo-editar').on('shown.bs.modal', function (evento) {
	var botao = $(evento.relatedTarget);
	var op = botao.data('op');
        var cpf = botao.data('cpf');
	var janela = $(this);
	janela.find('#op').val(op);
        janela.find('#cpf').val(cpf);
	if (op == "I") {
	  janela.find('#nome').val('');
	  janela.find('#telefone').val('');
	}
	else {
	  $.ajax({
            type: "POST",
            url: "14-loja-obter-cliente.php",
            data: "cpf=" + cpf,
            success: function(texto){
              if (texto != '') {
	        var vetor = texto.split(";");
	        janela.find('#nome').val(vetor[0]);
		janela.find('#telefone').val(vetor[1]);
	      }
            }
          });
	}
      });
	  
      $("#formulario-cliente").submit(function(evento){
        evento.preventDefault();
        salvar();
      });
	  
      function salvar(){
	var op = $('#op').val();
	var cpf = $('#cpf').val();
        var nome = $('#nome').val();
        var telefone = $('#telefone').val();   
        $.ajax({
          type: "POST",
          url: "14-loja-manutencao-cliente.php",
          data: "op=" + op + "&cpf=" + cpf + "&nome=" + nome + "&telefone=" + telefone,
          success: function(texto){
            if (texto != '')
	      alert(texto);
	    $("#dialogo-editar .close").click();
            $('#tabela-clientes').load('14-loja-relacao-cliente.php #tabela-clientes');			
          }
        });
      }
      </script>
    </div>
  </body>
</html>