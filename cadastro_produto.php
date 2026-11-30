
<?php

session_start();

// CONTAR OS PRODUTOS DO CARRINHO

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

    <title>Cadastrar Produto | Amisadora</title>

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

    <!-- FORMULÁRIO DE CADASTRO -->

    <main>

        <section class="cadastro-produto">

            <h2>Cadastrar novo produto</h2>

            <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">

                <label>Nome da roupa:</label>
                <input type="text" name="nome" required>

                <label>Descrição:</label>
                <textarea name="descricao" required></textarea>

                <label>Preço:</label>
                <input type="number" name="preco" step="0.01" min="0.01" required>

                <label>Categoria:</label>
                <input type="text" name="categoria" required>

                <label>Quantidade em estoque:</label>
                <input type="number" name="estoque" min="0" required>

                <label>Imagem da roupa:</label>
                <input type="file" name="imagem" accept="image/jpeg,image/png,image/webp" required>

                <button type="submit">Cadastrar produto</button>

            </form>

        </section>

    </main>

</body>

</html>
