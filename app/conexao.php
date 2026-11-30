
<?php

$servidor = "localhost:3306";
$usuario = "root";
$senha_banco = "";
$banco = "amisadora2";

$conexao = mysqli_connect($servidor, $usuario, $senha_banco, $banco);

if (!$conexao) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");

?>
