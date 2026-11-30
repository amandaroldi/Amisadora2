
<?php

session_start();

$carrinho = $_SESSION["carrinho"] ?? [];

$quantidade_carrinho = 0;

foreach ($carrinho as $item) {
    $quantidade_carrinho += $item["quantidade"];
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Meu carrinho | Amisadora</title>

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

    <!-- CONTEÚDO DO CARRINHO -->

    <main>

        <section class="pagina-carrinho">

            <h1>Meu carrinho</h1>

            <?php if (empty($carrinho)): ?>

                <p class="carrinho-vazio">
                    Seu carrinho está vazio.
                </p>

                <a href="index.php" class="botao-voltar">
                    Continuar comprando
                </a>

            <?php else: ?>

                <?php foreach ($carrinho as $id => $item): ?>

                    <div class="item-carrinho">

                        <div class="informacoes-carrinho">

                            <h2>
                                <?php echo htmlspecialchars($item["nome"]); ?>
                            </h2>

                            <p>
                                R$ <?php echo number_format($item["preco"], 2, ',', '.'); ?>
                            </p>

                            <div class="controle-quantidade">

                                <span>Quantidade:</span>

                                <a href="alterar_quantidade.php?id=<?php echo (int) $id; ?>&acao=menos">
                                    -
                                </a>

                                <span><?php echo $item["quantidade"]; ?></span>

                                <a href="alterar_quantidade.php?id=<?php echo (int) $id; ?>&acao=mais">
                                    +
                                </a>

                            </div>

                            <p>
                                Subtotal:
                                R$ <?php echo number_format($item["preco"] * $item["quantidade"], 2, ',', '.'); ?>
                            </p>

                            <a
                                href="remover_carrinho.php?id=<?php echo (int) $id; ?>"
                                class="botao-remover"
                                onclick="return confirm('Tem certeza que deseja remover este produto do carrinho?')"
                            >
                                Remover
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

                <?php

                $total = 0;

                foreach ($carrinho as $item) {
                    $total += $item["preco"] * $item["quantidade"];
                }

                ?>

                <div class="total-carrinho">

                    <h2>
                        Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
                    </h2>

                </div>

                <a href="finalizar_compra.php" class="botao-finalizar">
                    Finalizar compra
                </a>

                <a href="index.php" class="botao-voltar">
                    Continuar comprando
                </a>

            <?php endif; ?>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
