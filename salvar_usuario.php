
<?php

session_start();

require_once "app/conexao.php";

// RECEBER OS DADOS DO FORMULÁRIO

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";
$confirmar_senha = $_POST["confirmar_senha"] ?? "";

// VERIFICAR SE TODOS OS CAMPOS FORAM PREENCHIDOS

if (
    $nome === "" ||
    $email === "" ||
    $senha === "" ||
    $confirmar_senha === ""
) {
    die("Preencha todos os campos.");
}

// VERIFICAR SE O E-MAIL É VÁLIDO

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Informe um e-mail válido.");
}

// VERIFICAR SE AS SENHAS SÃO IGUAIS

if ($senha !== $confirmar_senha) {
    die("As senhas não são iguais.");
}

// VERIFICAR SE O E-MAIL JÁ ESTÁ CADASTRADO

$consulta = "SELECT id FROM usuarios WHERE email = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($resultado) > 0) {

    mysqli_stmt_close($stmt);

    die("Este e-mail já está cadastrado.");

}

mysqli_stmt_close($stmt);

// PROTEGER A SENHA

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// CADASTRAR O USUÁRIO

$consulta = "INSERT INTO usuarios (nome, email, senha)
             VALUES (?, ?, ?)";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $nome,
    $email,
    $senha_hash
);

// VERIFICAR SE O CADASTRO FOI REALIZADO

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);

    header("Location: login.php");
    exit;

} else {

    echo "Erro ao cadastrar usuário: " . mysqli_stmt_error($stmt);

}

mysqli_stmt_close($stmt);

?>
