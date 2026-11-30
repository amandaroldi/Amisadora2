
<?php

session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION["pedido_id"])) {
    header("Location: index.php");
    exit;
}

require_once "app/conexao.php";

$pedido_id = (int) $_SESSION["pedido_id"];

$consulta = "SELECT total FROM pedidos WHERE id = ? AND usuario_id = ?";

$comando = mysqli_prepare($conexao, $consulta);

mysqli_stmt_bind_param($comando, "ii", $pedido_id, $_SESSION["usuario_id"]);

mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$pedido = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($comando);

if (!$pedido) {
    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pagamento por boleto | Amisadora</title>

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

                <span>
                    Olá, <?php echo htmlspecialchars(explode(" ", $_SESSION["usuario_nome"])[0]); ?>
                </span>

                <a href="sair.php" onclick="return confirm('Tem certeza que deseja sair da sua conta?')">Sair</a>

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
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2-1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>

                    </svg>

                </a>

            </div>

        </nav>

    </header>

    <!-- PAGAMENTO POR BOLETO -->

    <main>

        <section class="pagina-pagamento">

            <div class="titulo-pagamento">

                <span>ETAPA DE PAGAMENTO</span>

                <h1>Pagamento por boleto</h1>

                <p>Seu pedido foi registrado. Confira os detalhes abaixo.</p>

            </div>

            <div class="cartao-pagamento">

                <div class="icone-pagamento">BOL</div>

                <h2>Resumo do pedido</h2>

                <div class="linha-pagamento">

                    <span>Número do pedido</span>

                    <strong>#<?php echo $pedido_id; ?></strong>

                </div>

                <div class="linha-pagamento">

                    <span>Forma de pagamento</span>

                    <strong>Boleto bancário</strong>

                </div>

                <div class="valor-pagamento">

                    <span>Valor total</span>

                    <strong>
                        R$ <?php echo number_format($pedido["total"], 2, ',', '.'); ?>
                    </strong>

                </div>

                <div class="aviso-pagamento">

                    <strong>Informação importante</strong>

                    <p>
                        Esta é uma demonstração acadêmica. Nenhum boleto bancário real foi gerado.
                    </p>

                </div>

                <a href="confirmacao.php" class="botao-confirmar">
                    Continuar
                </a>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
