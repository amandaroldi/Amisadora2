
<?php

session_start();

require_once "app/conexao.php";

// VERIFICAR SE O USUÁRIO ESTÁ LOGADO

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// VERIFICAR SE O CARRINHO NÃO ESTÁ VAZIO

if (empty($_SESSION["carrinho"])) {
    header("Location: carrinho.php");
    exit;
}

// VERIFICAR A FORMA DE PAGAMENTO

if (!isset($_POST["forma_pagamento"]) || !in_array($_POST["forma_pagamento"], ["pix", "boleto"])) {
    header("Location: finalizar_compra.php");
    exit;
}

$forma_pagamento = $_POST["forma_pagamento"];

// RECEBER O ENDEREÇO DE ENTREGA

$campos_obrigatorios = [
    "cep",
    "estado",
    "cidade",
    "bairro",
    "rua",
    "numero"
];

foreach ($campos_obrigatorios as $campo) {

    if (!isset($_POST[$campo]) || !is_string($_POST[$campo]) || trim($_POST[$campo]) == "") {
        header("Location: finalizar_compra.php");
        exit;
    }

}

$cep = trim($_POST["cep"]);
$estado = trim($_POST["estado"]);
$cidade = trim($_POST["cidade"]);
$bairro = trim($_POST["bairro"]);
$rua = trim($_POST["rua"]);
$numero = trim($_POST["numero"]);
$complemento = isset($_POST["complemento"]) && is_string($_POST["complemento"])
    ? trim($_POST["complemento"])
    : "";

// RECUPERAR O CARRINHO

$carrinho = $_SESSION["carrinho"];

$total = 0;

// CALCULAR O VALOR TOTAL

foreach ($carrinho as $item) {

    $total += $item["preco"] * $item["quantidade"];

}

// INICIAR TRANSAÇÃO

$transacao_iniciada = false;

try {

    mysqli_begin_transaction($conexao);

    $transacao_iniciada = true;

    // REGISTRAR O PEDIDO COM O ENDEREÇO

    $usuario_id = $_SESSION["usuario_id"];

    $consulta = "INSERT INTO pedidos
                 (usuario_id, total, forma_pagamento, cep, estado, cidade, bairro, rua, numero, complemento)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $comando = mysqli_prepare($conexao, $consulta);

    mysqli_stmt_bind_param(
        $comando,
        "idssssssss",
        $usuario_id,
        $total,
        $forma_pagamento,
        $cep,
        $estado,
        $cidade,
        $bairro,
        $rua,
        $numero,
        $complemento
    );

    mysqli_stmt_execute($comando);

    // RECUPERAR O NÚMERO DO PEDIDO CRIADO

    $pedido_id = mysqli_insert_id($conexao);

    mysqli_stmt_close($comando);

    // REGISTRAR OS PRODUTOS DO PEDIDO

    foreach ($carrinho as $produto_id => $item) {

        $quantidade = $item["quantidade"];
        $preco = $item["preco"];

        $consulta = "INSERT INTO itens_pedido
                     (pedido_id, produto_id, quantidade, preco)
                     VALUES (?, ?, ?, ?)";

        $comando = mysqli_prepare($conexao, $consulta);

        mysqli_stmt_bind_param(
            $comando,
            "iiid",
            $pedido_id,
            $produto_id,
            $quantidade,
            $preco
        );

        mysqli_stmt_execute($comando);

        mysqli_stmt_close($comando);

    }

    // CONFIRMAR GRAVAÇÃO NO BANCO

    mysqli_commit($conexao);

    $transacao_iniciada = false;

    // GUARDAR INFORMAÇÕES DO PEDIDO NA SESSÃO

    $_SESSION["pedido_id"] = $pedido_id;

    // ESVAZIAR O CARRINHO

    unset($_SESSION["carrinho"]);

    // ENCAMINHAR PARA A PÁGINA DE PAGAMENTO

    if ($forma_pagamento == "pix") {

        header("Location: pix.php");

    } else {

        header("Location: boleto.php");

    }

    exit;

} catch (Throwable $erro) {

    if ($transacao_iniciada) {
        mysqli_rollback($conexao);
    }

    die("Erro ao registrar o pedido: " . $erro->getMessage());

}

?>
