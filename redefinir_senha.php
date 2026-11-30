
<?php

session_start();

if (!isset($_SESSION["usuario_recuperacao_id"])) {
    header("Location: recuperar_senha.php");
    exit;
}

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

    <title>Nova senha | Amisadora</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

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

                <a href="login.php">Login</a>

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

    <main>

        <section class="cadastro-usuario">

            <h2>Criar nova senha</h2>

            <p>
                Escolha uma nova senha para acessar sua conta.
            </p>

            <form action="salvar_nova_senha.php" method="POST">

                <label for="senha">Nova senha</label>

                <input
                    type="password"
                    id="senha"
                    name="senha"
                    minlength="8"
                    required
                    placeholder="Digite sua nova senha"
                >

                <label for="confirmar_senha">Confirmar nova senha</label>

                <input
                    type="password"
                    id="confirmar_senha"
                    name="confirmar_senha"
                    minlength="8"
                    required
                    placeholder="Digite novamente sua senha"
                >

                <button type="submit">Salvar nova senha</button>

            </form>

        </section>

    </main>

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
