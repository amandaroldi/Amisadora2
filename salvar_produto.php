
<?php

require_once "app/conexao.php";

// RECEBER OS DADOS DO FORMULÁRIO

// RECEBER OS DADOS DO FORMULÁRIO

extract($_POST, EXTR_SKIP);

// VERIFICAR SE A IMAGEM FOI ENVIADA

if (!isset($_FILES["imagem"]) || $_FILES["imagem"]["error"] !== UPLOAD_ERR_OK) {
    die("Erro: selecione uma imagem válida.");
}

// VERIFICAR O TIPO DA IMAGEM

$tiposPermitidos = ["image/jpeg", "image/png", "image/webp"];

$tipoImagem = mime_content_type($_FILES["imagem"]["tmp_name"]);

if (!in_array($tipoImagem, $tiposPermitidos)) {
    die("Erro: envie uma imagem JPG, PNG ou WEBP.");
}

// CRIAR UM NOME ÚNICO PARA A IMAGEM

$extensoes = [
    "image/jpeg" => "jpg",
    "image/png" => "png",
    "image/webp" => "webp"
];

$nomeImagem = uniqid("produto_") . "." . $extensoes[$tipoImagem];

// CAMINHO DA PASTA

$pasta = "assets/img/produtos/";

if (!is_dir($pasta)) {
    mkdir($pasta, 0775, true);
}

$caminhoImagem = $pasta . $nomeImagem;

// SALVAR A IMAGEM NA PASTA

if (!move_uploaded_file($_FILES["imagem"]["tmp_name"], $caminhoImagem)) {
    die("Erro ao salvar a imagem.");
}

// INSERIR OS DADOS NO BANCO DE DADOS

$consulta = "INSERT INTO produtos (nome, descricao, preco, imagem, categoria, estoque)
             VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexao, $consulta);

if (!$stmt) {
    die("Erro ao preparar o cadastro: " . mysqli_error($conexao));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssdssi",
    $nome,
    $descricao,
    $preco,
    $caminhoImagem,
    $categoria,
    $estoque
);

if (mysqli_stmt_execute($stmt)) {

    header("Location: sucesso_produto.php");
    exit;

} else {

    unlink($caminhoImagem);

    echo "Erro ao cadastrar produto: " . mysqli_stmt_error($stmt);

}

mysqli_stmt_close($stmt);

?>