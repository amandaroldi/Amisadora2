
<?php

session_start();

$quantidade_carrinho = 0;

if (isset($_SESSION["carrinho"])) {

    foreach ($_SESSION["carrinho"] as $item) {
        $quantidade_carrinho += $item["quantidade"];
    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mensagem enviada | Amisadora</title>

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

    <!-- CONFIRMAÇÃO DE ENVIO -->

    <main>

        <section class="cadastro-usuario">

            <h2>Mensagem enviada!</h2>

            <p>Sua mensagem foi enviada com sucesso.</p>

            <p>Agradecemos pelo contato e pelo interesse na Amisadora!</p>

            <p>Deseja enviar mais alguma coisa?</p>

            <a href="contato.php">
                <button type="button">Enviar outra mensagem</button>
            </a>

            <p class="link-login">
                Ou deseja voltar para a
                <a href="index.php">página inicial</a>?
            </p>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
