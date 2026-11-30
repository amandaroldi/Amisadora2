
<?php

session_start();

require_once "app/conexao.php";

// VERIFICAR SE EXISTE UMA RECUPERAÇÃO EM ANDAMENTO

if (!isset($_SESSION["email_recuperacao"])) {
    header("Location: recuperar_senha.php");
    exit;
}

// RECEBER O CÓDIGO

$codigo = trim($_POST["codigo"] ?? "");

if (!preg_match('/^[0-9]{6}$/', $codigo)) {
    die("Informe um código válido de seis números.");
}

// BUSCAR O CÓDIGO NO BANCO DE DADOS

$email = $_SESSION["email_recuperacao"];

$consulta = "SELECT r.id, r.usuario_id, r.codigo
             FROM recuperacao_senha r
             INNER JOIN usuarios u ON u.id = r.usuario_id
             WHERE u.email = ?
             AND r.usado = 0
             AND r.expira_em > NOW()
             ORDER BY r.id DESC
             LIMIT 1";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$recuperacao = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// VERIFICAR SE O CÓDIGO ESTÁ CORRETO

if (
    !$recuperacao ||
    !hash_equals($recuperacao["codigo"], hash("sha256", $codigo))
) {
    die("Código incorreto ou expirado. Solicite um novo código.");
}

// MARCAR O CÓDIGO COMO UTILIZADO

$consulta = "UPDATE recuperacao_senha
             SET usado = 1
             WHERE id = ?
             AND usado = 0
             AND expira_em > NOW()";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "i", $recuperacao["id"]);

mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) !== 1) {
    mysqli_stmt_close($stmt);
    die("Não foi possível validar o código. Solicite outro.");
}

mysqli_stmt_close($stmt);

// LIBERAR A REDEFINIÇÃO DE SENHA

$_SESSION["usuario_recuperacao_id"] = $recuperacao["usuario_id"];

header("Location: redefinir_senha.php");
exit;

?>
