
<?php

session_start();

require_once "app/conexao.php";

// VERIFICAR SE A RECUPERAÇÃO FOI AUTORIZADA

if (!isset($_SESSION["usuario_recuperacao_id"])) {
    header("Location: recuperar_senha.php");
    exit;
}

// RECEBER AS SENHAS

$senha = $_POST["senha"] ?? "";
$confirmar_senha = $_POST["confirmar_senha"] ?? "";

// VERIFICAR SE OS CAMPOS FORAM PREENCHIDOS

if ($senha === "" || $confirmar_senha === "") {
    die("Preencha todos os campos.");
}

// VERIFICAR O TAMANHO DA SENHA

if (strlen($senha) < 8) {
    die("A senha deve possuir pelo menos 8 caracteres.");
}

// VERIFICAR SE AS SENHAS SÃO IGUAIS

if ($senha !== $confirmar_senha) {
    die("As senhas não são iguais.");
}

// CRIPTOGRAFAR A NOVA SENHA

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$usuario_id = $_SESSION["usuario_recuperacao_id"];

// ATUALIZAR A SENHA NO BANCO DE DADOS

$consulta = "UPDATE usuarios SET senha = ? WHERE id = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "si", $senha_hash, $usuario_id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) >= 0) {

    mysqli_stmt_close($stmt);

    // REMOVER OS CÓDIGOS DE RECUPERAÇÃO UTILIZADOS

    $consulta = "DELETE FROM recuperacao_senha WHERE usuario_id = ?";

    $stmt = mysqli_prepare($conexao, $consulta);

    mysqli_stmt_bind_param($stmt, "i", $usuario_id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // ENCERRAR A RECUPERAÇÃO

    unset($_SESSION["usuario_recuperacao_id"]);
    unset($_SESSION["email_recuperacao"]);

    header("Location: login.php?senha_atualizada=1");
    exit;

} else {

    mysqli_stmt_close($stmt);
    die("Não foi possível atualizar sua senha. Tente novamente.");

}

?>
