
<?php

session_start();

require_once "app/conexao.php";
require_once "app/enviar_email.php";

// RECEBER O E-MAIL

$email = trim($_POST["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Informe um e-mail válido.");
}

// BUSCAR O USUÁRIO

$consulta = "SELECT id, nome FROM usuarios WHERE email = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// VERIFICAR SE O E-MAIL EXISTE

if (!$usuario) {
    die("Não encontramos uma conta com esse e-mail.");
}

// GERAR CÓDIGO DE RECUPERAÇÃO

$codigo = str_pad(random_int(0, 999999), 6, "0", STR_PAD_LEFT);

$codigo_hash = hash("sha256", $codigo);

$usuario_id = $usuario["id"];

// INVALIDAR CÓDIGOS ANTERIORES

$consulta = "DELETE FROM recuperacao_senha WHERE usuario_id = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "i", $usuario_id);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

// SALVAR NOVO CÓDIGO

$consulta = "INSERT INTO recuperacao_senha (usuario_id, codigo, expira_em)
             VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE))";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "is", $usuario_id, $codigo_hash);

if (!mysqli_stmt_execute($stmt)) {
    die("Não foi possível gerar o código. Tente novamente.");
}

mysqli_stmt_close($stmt);

// PREPARAR E-MAIL

$nome = htmlspecialchars($usuario["nome"], ENT_QUOTES, "UTF-8");

$mensagem = '
<div style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 30px;">
    <div style="max-width: 500px; margin: auto; background: white;">

        <div style="background: #000; color: white; padding: 25px; text-align: center;">
            <h1 style="letter-spacing: 5px;">AMISADORA</h1>
        </div>

        <div style="padding: 35px; text-align: center; color: #222;">

            <h2>Recuperação de senha</h2>

            <p>Olá, ' . $nome . '!</p>

            <p>Recebemos uma solicitação para redefinir a senha da sua conta.</p>

            <p>Utilize o código abaixo:</p>

            <div style="background: #f1f1f1; padding: 20px; margin: 25px 0;">
                <h1 style="letter-spacing: 10px; margin: 0;">' . $codigo . '</h1>
            </div>

            <p>Este código é válido por <strong>10 minutos</strong>.</p>

            <p>Se você não solicitou essa alteração, ignore este e-mail.</p>

        </div>

        <div style="background: #000; color: white; padding: 15px; text-align: center;">
            <small>AMISADORA - Moda e elegância</small>
        </div>

    </div>
</div>
';

// ENVIAR E-MAIL

if (enviarEmail($email, "Recuperação de senha - AMISADORA", $mensagem)) {

    $_SESSION["email_recuperacao"] = $email;

    header("Location: verificar_codigo.php");
    exit;

} else {

    $consulta = "DELETE FROM recuperacao_senha WHERE usuario_id = ?";

    $stmt = mysqli_prepare($conexao, $consulta);

    mysqli_stmt_bind_param($stmt, "i", $usuario_id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    die("Não foi possível enviar o e-mail. Tente novamente.");

}

?>
