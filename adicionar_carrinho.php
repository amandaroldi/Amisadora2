
<?php

session_start();

require_once "app/conexao.php";

// RECEBER O ID DO PRODUTO

// RECEBER OS DADOS DO FORMULÁRIO

extract($_POST, EXTR_SKIP);

// VERIFICAR O ID DO PRODUTO

if (!isset($id_produto) || !is_numeric($id_produto)) {
    die("Produto inválido.");
}

$id = (int) $id_produto;

// VERIFICAR SE O PRODUTO EXISTE NO BANCO

$consulta = "SELECT * FROM produtos WHERE id = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$produto = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$produto) {
    die("Produto não encontrado.");
}

// CRIAR O CARRINHO, CASO AINDA NÃO EXISTA

if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}

// ADICIONAR O PRODUTO AO CARRINHO

if (isset($_SESSION["carrinho"][$id])) {

    $_SESSION["carrinho"][$id]["quantidade"]++;

} else {

    $_SESSION["carrinho"][$id] = [
        "nome" => $produto["nome"],
        "preco" => $produto["preco"],
        "imagem" => $produto["imagem"],
        "quantidade" => 1
    ];

}

// REDIRECIONAR PARA O CARRINHO

header("Location: carrinho.php");
exit;

?>
