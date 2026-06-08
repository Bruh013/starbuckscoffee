<?php

    $servidor = "sql111.infinityfree.com";
    $usuario = "if0_41919955";
    $senha= "Taw181102";
    $banco = "if0_41919955_starbuckscoffe";

    $conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");
?>