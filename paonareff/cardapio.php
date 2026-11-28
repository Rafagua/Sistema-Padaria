<?php
require_once "dados.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - <?= htmlspecialchars($nomeNegocio) ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cardapio.php">Cardápio</a></li>
                    <li class="nav-item"><a class="nav-link" href="contato.php">Encomendas</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h1 class="fw-bold">Nosso cardápio</h1>
                    <p class="lead">Confira algumas opções da Pãonareff.</p>
                </div>

                <div class="row g-4 mb-5">

    <?php foreach ($produtos as $codigo => $produto): ?>

        <div class="col-12 col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">

                <div class="card-body">

                    <h2 class="h5">
                        <?= htmlspecialchars($produto["nome"]) ?>
                    </h2>

                    <img
                        src="<?= htmlspecialchars($produto["imagem"]) ?>"
                        alt="<?= htmlspecialchars($produto["nome"]) ?>"
                        width="150"
                    >

                    <p>
                        <?= htmlspecialchars($produto["descricao"]) ?>
                    </p>

                    <p>
                        Categoria:
                        <?= htmlspecialchars($produto["categoria"]) ?>
                    </p>

                    <span class="fw-bold">
                        R$ <?= number_format($produto["preco"], 2, ",", ".") ?>
                    </span>

                    <?php if ($produto["estoque"]): ?>

                        <span class="badge bg-success">
                            Em estoque
                        </span>

                    <?php else: ?>

                        <span class="badge bg-danger">
                            Esgotado
                        </span>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>
                <h2 class="h3 fw-bold mb-3">Tabela de produtos</h2>

<div class="table-responsive">

    <table class="table table-striped table-bordered align-middle">

        <thead class="table-dark">

            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Disponibilidade</th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($produtos as $produto): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($produto["nome"]) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($produto["categoria"]) ?>
                    </td>

                    <td>
                        R$ <?= number_format($produto["preco"], 2, ",", ".") ?>
                    </td>

                    <td>

                        <?php if ($produto["estoque"]): ?>

                            <span class="badge bg-success">
                                Disponível
                            </span>

                        <?php else: ?>

                            <span class="badge bg-danger">
                                Esgotado
                            </span>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <div class="container">
            <p class="mb-0">Pãonareff &copy; 2026 - Padaria | Rafael e Diogo</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
