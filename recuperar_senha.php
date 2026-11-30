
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

    <title>Recuperar senha | Amisadora</title>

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

            <h2>Recuperar minha senha</h2>

            <p>
                Informe o e-mail cadastrado na sua conta.
                Enviaremos um código para você criar uma nova senha.
            </p>

            <form action="enviar_codigo.php" method="POST">

                <label for="email">E-mail cadastrado</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    placeholder="Digite seu e-mail"
                >

                <button type="submit">Enviar código</button>

            </form>

            <p class="link-login">
                Lembrou sua senha?
                <a href="login.php">Voltar ao login</a>
            </p>

        </section>

    </main>

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
