
<?php

session_start();

$quantidade_carrinho = 0;

if (isset($_SESSION["carrinho"])) {

    foreach ($_SESSION["carrinho"] as $item) {
        $quantidade_carrinho += $item["quantidade"];
    }

}

require_once "app/conexao.php";

$consulta = "SELECT * FROM produtos ORDER BY id DESC";

$resultado = mysqli_query($conexao, $consulta);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Amisadora | Moda Feminina</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>

<body>

    <!-- CABEÇALHO DA LOJA -->

    <header class="cabecalho">

        <div class="logo">
            <img src="assets/img/header.png" alt="Logo Amisadora">
        </div>

        <!-- FRASE DA MARCA -->

        <div class="frase-marca">
            <h1>Vista sua essência.</h1>
        </div>

        <!-- MENU DE NAVEGAÇÃO -->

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

    <!-- CONTEÚDO PRINCIPAL -->

    <main>

        <section class="destaque">

            <h2>Descubra a coleção Amisadora</h2>

            <p>Moda que expressa sua personalidade.</p>

            <a href="cadastro_produto.php" class="botao-cadastro">
                Cadastrar produto
            </a>

        </section>

        <!-- VITRINE DE PRODUTOS -->

        <section class="vitrine">

            <h2>Nossa coleção</h2>

            <div class="lista-produtos">

                <?php if (mysqli_num_rows($resultado) > 0): ?>

                    <?php while ($produto = mysqli_fetch_assoc($resultado)): ?>

                        <a href="produto.php?id=<?php echo $produto['id']; ?>" class="link-produto">

                            <div class="produto">

                                <img
                                    src="<?php echo htmlspecialchars($produto['imagem']); ?>"
                                    alt="<?php echo htmlspecialchars($produto['nome']); ?>"
                                >

                                <div class="informacoes-produto">

                                    <p class="categoria-produto">
                                        <?php echo htmlspecialchars($produto['categoria']); ?>
                                    </p>

                                    <h3>
                                        <?php echo htmlspecialchars($produto['nome']); ?>
                                    </h3>

                                    <p class="preco-produto">
                                        R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                                    </p>

                                </div>

                            </div>

                        </a>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="sem-produtos">
                        Nossa coleção está sendo preparada. Em breve teremos novidades!
                    </p>

                <?php endif; ?>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
