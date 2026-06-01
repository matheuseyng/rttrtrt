<?php
include_once('config.php');//inclui o arquivo de conexao com o banco de dados

if (isset($_POST['update'])) { // valida se foi clicado no botao enviar do formulário edição
  $id = $_POST['id'];//captura o ID do usuario vindo do formulario via POST
  $nome = $_POST['nome'];//captura o nome do usuario vindo do formulario via POST
  $senha = $_POST['senha'];
  $email = $_POST['email'];
  $telefone = $_POST['telefone'];
  $genero = $_POST['genero'];
  $data_nascimento = $_POST['data_nascimento'];
  $cidade = $_POST['cidade'];
  $estado = $_POST['estado'];
  $endereco = $_POST['endereco'];

//Cria uma consulta SQL para atualizar os dados do usuario no banco
//WHERE id='$id' identifica qual registro sera atualizado
  $sqlUpdate = "UPDATE usuarios SET
  nome ='$nome',senha='$senha',email='$email',telefone='$telefone',genero='$genero',
  data_nascimento='$data_nascimento',cidade='$cidade',estado='$estado',endereco='$endereco'
  WHERE id='$id'";

//executa a consulta de update no banco de dados
  $result = $conexao->query($sqlUpdate);
}
header('Location: sistema.php');

 ?>
