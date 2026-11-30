
<?php

session_start();

if (isset($_GET["id"]) && isset($_GET["acao"])) {

    $id = (int) $_GET["id"];
    $acao = $_GET["acao"];

    if (isset($_SESSION["carrinho"][$id])) {

        if ($acao == "mais") {

            $_SESSION["carrinho"][$id]["quantidade"]++;

        } elseif ($acao == "menos") {

            if ($_SESSION["carrinho"][$id]["quantidade"] > 1) {
                $_SESSION["carrinho"][$id]["quantidade"]--;
            }

        }

    }

}

header("Location: carrinho.php");
exit;

?>
