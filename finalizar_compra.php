
<?php

session_start();

// VERIFICAR SE O USUÁRIO ESTÁ LOGADO

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

// VERIFICAR SE O CARRINHO POSSUI PRODUTOS

if (empty($_SESSION["carrinho"])) {
    header("Location: carrinho.php");
    exit;
}

// CALCULAR A QUANTIDADE E O VALOR TOTAL

$carrinho = $_SESSION["carrinho"];

$quantidade_carrinho = 0;
$total = 0;

foreach ($carrinho as $item) {

    $quantidade_carrinho += $item["quantidade"];
    $total += $item["preco"] * $item["quantidade"];

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Finalizar compra | Amisadora</title>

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

    <!-- CONTEÚDO DA COMPRA -->

    <main>

        <section class="finalizacao">

            <div class="titulo-finalizacao">

                <h1>Finalizar compra</h1>

                <p>Estamos quase lá! Confira seu pedido antes de concluir.</p>

            </div>

            <div class="finalizacao-layout">

                <!-- RESUMO DO PEDIDO -->

                <div class="resumo-finalizacao">

                    <h2>Seu pedido</h2>

                    <?php foreach ($carrinho as $item): ?>

                        <div class="produto-finalizacao">

                            <div>

                                <h3>
                                    <?php echo htmlspecialchars($item["nome"]); ?>
                                </h3>

                                <p>
                                    Quantidade: <?php echo $item["quantidade"]; ?>
                                </p>

                            </div>

                            <strong>
                                R$ <?php echo number_format($item["preco"] * $item["quantidade"], 2, ',', '.'); ?>
                            </strong>

                        </div>

                    <?php endforeach; ?>

                    <div class="total-finalizacao">

                        <span>Total da compra</span>

                        <strong>
                            R$ <?php echo number_format($total, 2, ',', '.'); ?>
                        </strong>

                    </div>

                </div>

                <!-- DADOS E PAGAMENTO -->

                <div class="dados-finalizacao">

                    <h2>Dados do cliente</h2>

                    <div class="dados-cliente">

                        <p>Nome</p>

                        <strong>
                            <?php echo htmlspecialchars($_SESSION["usuario_nome"]); ?>
                        </strong>

                    </div>

                    <div class="dados-cliente">

                        <p>E-mail</p>

                        <strong>
                            <?php echo htmlspecialchars($_SESSION["usuario_email"]); ?>
                        </strong>

                    </div>

                    <form action="processar_pedido.php" method="POST">

                        <!-- ENDEREÇO DE ENTREGA -->

                        <h2>Endereço de entrega</h2>

                        <div class="campos-endereco">

                            <div class="campo-endereco">

                                <label for="cep">CEP</label>

                                <input type="text"
                                       id="cep"
                                       name="cep"
                                       placeholder="00000-000"
                                       maxlength="9"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="estado">Estado</label>

                                <input type="text"
                                       id="estado"
                                       name="estado"
                                       placeholder="Ex: Bahia"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="cidade">Cidade</label>

                                <input type="text"
                                       id="cidade"
                                       name="cidade"
                                       placeholder="Sua cidade"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="bairro">Bairro</label>

                                <input type="text"
                                       id="bairro"
                                       name="bairro"
                                       placeholder="Seu bairro"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="rua">Rua/Avenida</label>

                                <input type="text"
                                       id="rua"
                                       name="rua"
                                       placeholder="Nome da rua ou avenida"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="numero">Número</label>

                                <input type="text"
                                       id="numero"
                                       name="numero"
                                       placeholder="Nº da residência"
                                       required>

                            </div>

                            <div class="campo-endereco">

                                <label for="complemento">Complemento (opcional)</label>

                                <input type="text"
                                       id="complemento"
                                       name="complemento"
                                       placeholder="Apartamento, casa, referência...">

                            </div>

                        </div>

                        <!-- FORMA DE PAGAMENTO -->

                        <h2>Forma de pagamento</h2>

                        <label class="opcao-pagamento">

                            <input type="radio" name="forma_pagamento" value="pix" required>

                            <span>
                                <strong>PIX</strong>
                                <small>Pagamento via PIX</small>
                            </span>

                        </label>

                        <label class="opcao-pagamento">

                            <input type="radio" name="forma_pagamento" value="boleto" required>

                            <span>
                                <strong>Boleto bancário</strong>
                                <small>Pagamento via boleto</small>
                            </span>

                        </label>

                        <button type="submit" class="botao-confirmar">
                            Confirmar pedido
                        </button>

                        <a href="carrinho.php" class="voltar-carrinho">
                            Voltar ao carrinho
                        </a>

                    </form>

                </div>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->

    <footer class="rodape">

        <p>© 2026 - Amisadora. Todos os direitos reservados de Amanda Roldi e Isadora Santana.</p>

    </footer>

</body>

</html>
