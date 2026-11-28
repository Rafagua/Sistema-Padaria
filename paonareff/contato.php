<?php

require_once "dados.php";

$erros = [];

$pedido = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome_cliente"] ?? "");

    $telefone = preg_replace(
        "/\D/",
        "",
        $_POST["telefone_cliente"] ?? ""
    );

    $email = trim($_POST["email_cliente"] ?? "");

    $produto = $_POST["produto_encomenda"] ?? "";

    $quantidade = filter_var(
        $_POST["quantidade_produto"] ?? "",
        FILTER_VALIDATE_INT
    );

    $data = $_POST["data_desejada"] ?? "";

    $tipoPedido = $_POST["tipo_pedido"] ?? "";

    $confirmacao = isset($_POST["confirmacao_pedido"]);

    $observacoes = trim(
        $_POST["observacoes_pedido"] ?? ""
    );



    if ($nome === "") {
        $erros[] = "Informe seu nome.";
    }



    if (strlen($telefone) !== 10 && strlen($telefone) !== 11) {
        $erros[] = "Informe um telefone válido.";
    }


    

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Informe um e-mail válido.";
    }



    if ($produto === "outro") {

        if ($observacoes === "") {
            $erros[] = "Especifique o produto nas observações.";
        }

    } elseif (!isset($produtos[$produto])) {

        $erros[] = "Selecione um produto válido.";

    } elseif (!$produtos[$produto]["estoque"]) {

        $erros[] = "O produto selecionado está esgotado.";

    }



    if ($quantidade === false || $quantidade < 1) {
        $erros[] = "Informe uma quantidade válida.";
    }



    $dataObjeto = DateTime::createFromFormat("!Y-m-d", $data);

    if (
        !$dataObjeto ||
        $dataObjeto->format("Y-m-d") !== $data ||
        $data < date("Y-m-d")
    ) {
        $erros[] = "Escolha uma data válida.";
    }



    if (
        $tipoPedido !== "retirada" &&
        $tipoPedido !== "entrega"
    ) {
        $erros[] = "Escolha retirada ou entrega.";
    }


    if (!$confirmacao) {
        $erros[] = "Confirme as informações do pedido.";
    }



    if (empty($erros)) {

        if (isset($produtos[$produto])) {

            $nomeProduto = $produtos[$produto]["nome"];

            $total = $produtos[$produto]["preco"] * $quantidade;

        } else {

            $nomeProduto = $observacoes;

            $total = null;

        }

        $pedido = [

            "nome" => $nome,

            "telefone" => $telefone,

            "email" => $email,

            "produto" => $nomeProduto,

            "quantidade" => $quantidade,

            "data" => $data,

            "tipo" => $tipoPedido,

            "observacoes" => $observacoes,

            "total" => $total

        ];

    }

}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encomendas - <?= htmlspecialchars($nomeNegocio) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php"><?= htmlspecialchars($nomeNegocio) ?></a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Início</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="cardapio.php">Cardápio</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="contato.php">Encomendas</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <main>

        <section class="py-5">

            <div class="container">

                <div class="row g-5">

                    <div class="col-12 col-lg-5">

                        <h1 class="fw-bold">Faça sua encomenda</h1>

                        <p class="lead">
                            Preencha o formulário e conte para a Pãonareff o que você precisa.
                        </p>

                        <div class="card shadow-sm mt-4">

                            <div class="card-body">

                                <h2 class="h5">Informações</h2>

                                <p class="mb-2">
                                    <strong>Telefone:</strong>
                                    <?= htmlspecialchars($contato) ?>
                                </p>

                                <p class="mb-2">
                                    <strong>Horário:</strong> 06h às 19h
                                </p>

                                <p class="mb-0">
                                    <strong>Atendimento:</strong> todos os dias
                                </p>

                            </div>

                        </div>

                    </div>
                    
                    <?php if (!empty($erros)): ?>

                            <div class="alert alert-danger">

                                <strong>Corrija os seguintes problemas:</strong>

                                <ul class="mb-0">

                                    <?php foreach ($erros as $erro): ?>

                                        <li>
                                            <?= htmlspecialchars($erro) ?>
                                        </li>

                                    <?php endforeach; ?>

                                </ul>

                            </div>

                        <?php endif; ?>

                    <div class="col-12 col-lg-7">
                        <form
                            id="formEncomenda"
                            class="card shadow-sm p-4"
                            method="POST"
                            action="contato.php"
                            novalidate
                        >

                            <h2 class="h4 mb-4">Dados da encomenda</h2>

                            <div class="row">

                                <div class="col-12 col-md-6 mb-3">

                                    <label for="nome" class="form-label">Nome</label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nome"
                                        name="nome_cliente"
                                        placeholder="Seu nome"
                                        required
                                    >

                                    <div class="invalid-feedback">
                                        Informe seu nome.
                                    </div>

                                </div>

                                <div class="col-12 col-md-6 mb-3">

                                    <label for="telefone" class="form-label">Telefone</label>

                                    <input
                                        type="tel"
                                        class="form-control"
                                        id="telefone"
                                        name="telefone_cliente"
                                        placeholder="(22) 99999-9999"
                                        required
                                    >

                                    <div class="invalid-feedback">
                                        Informe um telefone válido.
                                    </div>

                                </div>

                            </div>

                            <div class="mb-3">

                                <label for="email" class="form-label">E-mail</label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email_cliente"
                                    placeholder="seuemail@email.com"
                                    required
                                >

                                <div class="invalid-feedback">
                                    Informe um e-mail válido.
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-12 col-md-4 mb-3">

                                    <label for="produto" class="form-label">Produto</label>

                                    <select
                                        class="form-select"
                                        id="produto"
                                        name="produto_encomenda"
                                        required
                                    >

                                        <option value="" selected disabled>
                                            Escolha um produto
                                        </option>

                                        <?php foreach ($produtos as $codigo => $item): ?>

                                            <option
                                                value="<?= htmlspecialchars($codigo) ?>"
                                                <?= !$item["estoque"] ? "disabled" : "" ?>
                                            >
                                                <?= htmlspecialchars($item["nome"]) ?>
                                                <?= !$item["estoque"] ? "(Esgotado)" : "" ?>
                                            </option>

                                        <?php endforeach; ?>

                                        <option value="outro">
                                            Outro
                                        </option>
                                    </select>

                                    <div class="invalid-feedback">
                                        Escolha um produto.
                                    </div>

                                </div>

                                <div class="col-12 col-md-4 mb-3">

                                    <label for="quantidade" class="form-label">
                                        Quantidade
                                    </label>

                                    <input
                                        type="number"
                                        class="form-control"
                                        id="quantidade"
                                        name="quantidade_produto"
                                        min="1"
                                        step="1"
                                        placeholder="Quantidade"
                                        required
                                    >

                                    <div class="invalid-feedback">
                                        Informe uma quantidade inteira maior que zero.
                                    </div>

                                </div>

                                <div class="col-12 col-md-4 mb-3">

                                    <label for="data" class="form-label">
                                        Data desejada
                                    </label>

                                    <input
                                        type="date"
                                        class="form-control"
                                        id="data"
                                        name="data_desejada"
                                        required
                                    >

                                    <div class="invalid-feedback">
                                        Escolha uma data válida.
                                    </div>

                                </div>

                            </div>

                            <div class="col-12 mb-3">

                                <div class="preco-final">

                                    <p class="mb-2">
                                        Preço unitário:
                                        <strong id="precoUnitario">R$ 0,00</strong>
                                    </p>

                                    <p class="mb-0">
                                        Preço final:
                                        <strong id="precoTotal">R$ 0,00</strong>
                                    </p>

                                </div>

                            </div>

                            <div class="mb-3">

                                <label class="form-label">Tipo de pedido</label>

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="tipo_pedido"
                                        id="retirada"
                                        value="retirada"
                                        required
                                    >

                                    <label class="form-check-label" for="retirada">
                                        Retirada na padaria
                                    </label>

                                </div>

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="tipo_pedido"
                                        id="entrega"
                                        value="entrega"
                                        required
                                    >

                                    <label class="form-check-label" for="entrega">
                                        Entrega
                                    </label>

                                </div>

                                <div id="erroTipoPedido" class="text-danger small mt-1 d-none">
                                    Escolha retirada ou entrega.
                                </div>

                            </div>

                            <div class="mb-3">

                                <label for="observacoes" class="form-label">
                                    Observações
                                </label>

                                <textarea
                                    class="form-control"
                                    id="observacoes"
                                    name="observacoes_pedido"
                                    rows="4"
                                    placeholder="Escreva os detalhes da sua encomenda"
                                ></textarea>

                            </div>

                            <div class="form-check mb-3">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    value="sim"
                                    id="confirmacao"
                                    name="confirmacao_pedido"
                                    required
                                >

                                <label class="form-check-label" for="confirmacao">
                                    Confirmo que as informações estão corretas.
                                </label>

                                <div class="invalid-feedback">
                                    Confirme que as informações estão corretas.
                                </div>

                            </div>

                            <button type="submit" class="btn btn-dark">
                                Enviar encomenda
                            </button>

                            <div
                                id="mensagemSucesso"
                                class="alert alert-success mt-3 <?= $pedido ? "" : "d-none" ?>"
                                role="status"
                            >

                                <?php if ($pedido): ?>

                                    <h5>Encomenda recebida com sucesso!</h5>

                                    <p>
                                        Nome:
                                        <?= htmlspecialchars($pedido["nome"]) ?>
                                    </p>

                                    <p>
                                        Produto:
                                        <?= htmlspecialchars($pedido["produto"]) ?>
                                    </p>

                                    <p>
                                        Quantidade:
                                        <?= $pedido["quantidade"] ?>
                                    </p>

                                    <p>
                                        Data:
                                        <?= htmlspecialchars($pedido["data"]) ?>
                                    </p>

                                    <p>
                                        Tipo:
                                        <?= htmlspecialchars($pedido["tipo"]) ?>
                                    </p>

                                    <p>
                                        Total:

                                        <?php if ($pedido["total"] !== null): ?>

                                            R$ <?= number_format($pedido["total"], 2, ",", ".") ?>

                                        <?php else: ?>

                                            Sob consulta

                                        <?php endif; ?>

                                    </p>

                                <?php endif; ?>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <footer class="bg-dark text-white text-center py-3">

        <div class="container">

            <p class="mb-0">
                Pãonareff &copy; 2026 - Padaria | Rafael e Diogo
            </p>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>

</html>