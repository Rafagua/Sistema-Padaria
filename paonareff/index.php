
<?php
require_once "dados.php";
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($nomeNegocio) ?> - Padaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <?= htmlspecialchars($nomeNegocio) ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="cardapio.php">Cardápio</a></li>
                    <li class="nav-item"><a class="nav-link" href="contato.php">Encomendas</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-6 text-center text-lg-start">
                    <p class="text-uppercase fw-bold mb-2">
                        Padaria <?= htmlspecialchars($nomeNegocio) ?>
                    </p>

                    <h1 class="display-4 fw-bold">
                        Pão fresquinho, do nosso forno para você.
                    </h1>

                    <p class="lead">
                        <?= htmlspecialchars($slogan) ?>
                    </p>

                    <a href="cardapio.php" class="btn btn-dark btn-lg">Ver cardápio</a>
                </div>

                <div class="col-12 col-lg-6 text-center">
                    <img src="logo.png" class="img-fluid logo-home" alt="Logo da padaria Pãonareff">
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="py-5">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">
                        Destaques da <?= htmlspecialchars($nomeNegocio) ?>
                    </h2>
                    <p>Alguns dos favoritos do nosso cardápio.</p>
                </div>

                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title h5">Pão francês</h3>
                                <img src="pao.png" alt="" width="100">
                                <p class="card-text">
                                    Crocante por fora e macio por dentro, perfeito para o café da manhã.
                                </p>
                                <p class="fw-bold mb-0">R$ 0,70</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title h5">Sonho de creme</h3>
                                <img src="sonho.png" alt="" width="100">
                                <p class="card-text">
                                    Massa macia com recheio cremoso para acompanhar seu café.
                                </p>
                                <p class="fw-bold mb-0">R$ 6,00</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h3 class="card-title h5">Coxinha</h3>
                                <img src="coxinha.png" alt="" width="100">
                                <p class="card-text">
                                    Salgado crocante com recheio de frango, preparado diariamente.
                                </p>
                                <p class="fw-bold mb-0">R$ 5,00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-dark py-5">
            <div class="container text-center">
                <h2 class="fw-bold">Tudo para o seu café</h2>
                <p class="mb-4">Confira nosso cardápio e faça sua encomenda.</p>
                <a href="contato.php" class="btn btn-light">Fazer uma encomenda</a>
            </div>
        </section>
        <section class="py-5 diferenciais">
    <div class="container">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Por que escolher a Pãonareff?</h2>
            <p>Qualidade e sabor em cada detalhe.</p>
        </div>

        <div class="row g-4 text-center">

            <div class="col-md-4">
                <div class="diferencial-card">
                    <h3>🥖</h3>
                    <h4>Produtos fresquinhos</h4>
                    <p>Opções deliciosas para todos os momentos.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="diferencial-card">
                    <h3>❤️</h3>
                    <h4>Dedicação</h4>
                    <p>Cuidado e atenção em cada produto.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="diferencial-card">
                    <h3>☕</h3>
                    <h4>Sabor especial</h4>
                    <p>O acompanhamento perfeito para seu café.</p>
                </div>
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
