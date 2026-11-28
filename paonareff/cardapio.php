<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Pãonareff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">Pãonareff</a>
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
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Pão francês</h2> <img src="pao.png" alt="" width="100">
                                <p>Tradicional e crocante.</p>
                                <span class="fw-bold">R$ 0,70</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Pão de queijo</h2> <img src="paodequeijo.png" alt="" width="100">
                                <p>Macio e preparado para o café.</p>
                                <span class="fw-bold">R$ 3,50</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Sonho de creme</h2> <img src="sonho.png" alt="" width="100">
                                <p>Massa macia e recheio cremoso.</p>
                                <span class="fw-bold">R$ 6,00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Coxinha</h2> <img src="coxinha.png" alt="" width="100">
                                <p>Salgado de frango crocante.</p>
                                <span class="fw-bold">R$ 5,00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Bolo de chocolate</h2> <img src="https://png.pngtree.com/png-vector/20250118/ourmid/pngtree-slice-of-chocolate-cake-on-a-plate-representing-delicious-desserts-and-png-image_15261686.png" alt="" width="100">
                                <p>Uma opção para dividir com a família.</p>
                                <span class="fw-bold">R$ 25,00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body">
                                <h2 class="h5">Café</h2> <img src="https://static.vecteezy.com/system/resources/thumbnails/053/581/271/small/a-white-coffee-cup-with-steam-rising-from-it-sits-on-a-white-saucer-png.png" alt="" width="100">
                                <p>Quentinho para acompanhar seu pedido.</p>
                                <span class="fw-bold">R$ 4,00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <h2 class="h3 fw-bold mb-3">Tabela de produtos</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Produto</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Pão francês</td><td>Pães</td><td>R$ 0,70</td></tr>
                            <tr><td>Pão de queijo</td><td>Pães</td><td>R$ 3,50</td></tr>
                            <tr><td>Sonho de creme</td><td>Doces</td><td>R$ 6,00</td></tr>
                            <tr><td>Coxinha</td><td>Salgados</td><td>R$ 5,00</td></tr>
                            <tr><td>Bolo de chocolate</td><td>Bolos</td><td>R$ 25,00</td></tr>
                            <tr><td>Café</td><td>Bebidas</td><td>R$ 4,00</td></tr>
                        </tbody>
                    </table>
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
