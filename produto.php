
<?php

session_start();

require_once "app/conexao.php";

// CONTAR OS PRODUTOS DO CARRINHO

$quantidade_carrinho = 0;

if (isset($_SESSION["carrinho"])) {

    foreach ($_SESSION["carrinho"] as $item) {
        $quantidade_carrinho += $item["quantidade"];
    }

}

// RECEBER O ID DO PRODUTO

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Produto não encontrado.");
}

$id = (int) $_GET["id"];

// BUSCAR O PRODUTO NO BANCO

$consulta = "SELECT * FROM produtos WHERE id = ?";

$stmt = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

$produto = mysqli_fetch_assoc($resultado);

if (!$produto) {
    die("Produto não encontrado.");
}

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($produto["nome"]); ?> | Amisadora</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- CABEÇALHO -->

    <header class="cabecalho">

        <div class="logo">
            <img src="assets/img/header.png" alt="Logo Amisadora">
        </div>

        <nav class="navegacao">

            <div class="menu-esquerdo">
                <a href="index.php">Início</a>
                <a href="contato.php">Contato</a>
            </div>

            <div class="menu-direito">

                <?php if (isset($_SESSION["usuario_id"])): ?>

                    <span>
                        Olá, <?php echo htmlspecialchars(explode(" ", $_SESSION["usuario_nome"])[0]); ?>
                    </span>

                    <a href="sair.php" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a>

                <?php else: ?>

                    <a href="login.php">Login</a>

                <?php endif; ?>

                <a href="carrinho.php" class="icone-carrinho" aria-label="Carrinho de compras">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        width="23" height="23"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="9" cy="21" r="1"/>
                        <circle cx="20" cy="21" r="1"/>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                    </svg>

                    <?php if ($quantidade_carrinho > 0): ?>
                        <span class="contador-carrinho">
                            <?php echo $quantidade_carrinho; ?>
                        </span>
                    <?php endif; ?>

                </a>

            </div>

        </nav>

    </header>

    <!-- DETALHES DO PRODUTO -->

    <main>

        <section class="detalhes-produto">

            <div class="imagem-detalhe">
                <img
                    src="<?php echo htmlspecialchars($produto["imagem"]); ?>"
                    alt="<?php echo htmlspecialchars($produto["nome"]); ?>"
                >
            </div>

            <div class="informacoes-detalhe">

                <p class="categoria-produto">
                    <?php echo htmlspecialchars($produto["categoria"]); ?>
                </p>

                <h1>
                    <?php echo htmlspecialchars($produto["nome"]); ?>
                </h1>

                <p class="preco-detalhe">
                    R$ <?php echo number_format($produto["preco"], 2, ',', '.'); ?>
                </p>

                <p class="descricao-detalhe">
                    <?php echo nl2br(htmlspecialchars($produto["descricao"])); ?>
                </p>

                <form action="adicionar_carrinho.php" method="POST">

                    <input type="hidden" name="id_produto" value="<?php echo $produto['id']; ?>">

                    <button class="botao-adicionar" type="submit">
                        Adicionar ao carrinho
                    </button>

                </form>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">
        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>
    </footer>

</body>
</html>