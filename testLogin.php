<?php

session_start();

include_once('config.php');

if(isset($_POST['email']) && isset($_POST['senha'])) {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios
            WHERE email = '$email'
            AND senha = '$senha'";

    $result = $conexao->query($sql);

    if(mysqli_num_rows($result) < 1) {

        unset($_SESSION['email']);
        unset($_SESSION['senha']);

        header('Location: login.php');

    } else {

        $_SESSION['email'] = $email;
        $_SESSION['senha'] = $senha;

        header('Location: sistema.php');
    }
}
?>
