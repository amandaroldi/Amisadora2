
<?php

session_start();

require_once "app/conexao.php";

// RECEBER OS DADOS DO FORMULÁRIO

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

// VERIFICAR SE OS CAMPOS FORAM PREENCHIDOS

if ($email === "" || $senha === "") {
    die("Preencha todos os campos.");
}

// BUSCAR O USUÁRIO PELO E-MAIL

$consulta = "SELECT * FROM usuarios WHERE email = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// VERIFICAR A SENHA

if ($usuario) {

    $senha_correta = false;

    // VERIFICAR SE A SENHA ESTÁ PROTEGIDA COM PASSWORD_HASH

    if (password_verify($senha, $usuario["senha"])) {

        $senha_correta = true;

    } 
    // VERIFICAR SENHAS ANTIGAS EM TEXTO NORMAL

    elseif ($senha === $usuario["senha"]) {

        $senha_correta = true;

        // ATUALIZAR A SENHA ANTIGA PARA O FORMATO PROTEGIDO

        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        $consulta = "UPDATE usuarios SET senha = ? WHERE id = ?";

        $stmt = mysqli_prepare($conexao, $consulta);

        mysqli_stmt_bind_param(
            $stmt,
            "si",
            $senha_hash,
            $usuario["id"]
        );

        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

    }

    // VERIFICAR SE O LOGIN ESTÁ CORRETO

    if ($senha_correta) {

        session_regenerate_id(true);

        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["usuario_nome"] = $usuario["nome"];
        $_SESSION["usuario_email"] = $usuario["email"];

        header("Location: index.php");
        exit;

    }

}

// CASO O E-MAIL OU A SENHA ESTEJAM INCORRETOS

echo "E-mail ou senha incorretos.";

?>
