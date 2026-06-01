<?php
//verifica que o parametro id foi enviado via GET e não está vazio
if (!empty($_GET['id'])) {
  //inclui o arquivo de configuração do banco de dados(conexão)
  include_once('config.php');
//armazena o valor do ID  recebido na variavel $id
  $id = $_GET['id'];
//cria uma consulta SQL para selecione o usuario com o id informado
  $sqlSelect = "SELECT * FROM usuarios WHERE id=$id";
//executa a consulta no banco de dados
  $result = $conexao->query($sqlSelect);
//verifica se a consulta retornou pelo menos um registro
  if ($result->num_rows >0) {
//cria a consulta SQL para deletar o usuario selecionado(com o id informado)
    $sqlDelet = "DELETE FROM usuarios WHERE  id=$id";
//executa a exlusão no banco de dados
    $resultDelete = $conexao->query($sqlDelet);
  }
}
//redireciona para a pagina do sistema
header('Location: sistema.php');
 ?>
