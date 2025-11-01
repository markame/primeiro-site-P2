<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nintendo - Inspirado</title>

    <!-- CDN do Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Estilos personalizados */
        .hero-section {
            background: url('https://www.nintendo.com/content/dam/noa/en_US/images/home/nintendo-switch-oled-model-hero.jpg') no-repeat center center;
            background-size: cover;
            height: 80vh;
            color: white;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .btn-custom {
            background-color: #e60012;
            color: white;
            font-size: 18px;
            padding: 12px 30px;
            border-radius: 5px;
            text-transform: uppercase;
            border: none;
        }

        .btn-custom:hover {
            background-color: #b5000f;
        }

        .card-custom {
            border: 1px solid #ccc;
            margin-top: 20px;
        }

        .card-custom img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .footer {
            background-color: #111;
            color: white;
            padding: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<!-- Cabeçalho -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Nintendo</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Jogos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Consoles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Notícias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Suporte</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Seção Hero -->
<div class="hero-section">
    <h1 class="display-4">Bem-vindo ao Mundo Nintendo!</h1>
    <p class="lead">Explore os melhores jogos, consoles e muito mais!</p>
    <a href="#" class="btn btn-custom">Descubra agora</a>
</div>

<!-- Seção de Jogos em Destaque -->
<div class="container my-5">
    <h2 class="text-center">Jogos em Destaque</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom">
                <img src="https://www.nintendo.com/content/dam/noa/en_US/images/feature/featured-games/breath-of-the-wild.jpg" alt="Zelda Breath of the Wild">
                <div class="card-body">
                    <h5 class="card-title">The Legend of Zelda: Breath of the Wild</h5>
                    <p class="card-text">Explore o vasto mundo de Hyrule e viva uma aventura épica.</p>
                    <a href="#" class="btn btn-custom">Jogar agora</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom">
                <img src="https://www.nintendo.com/content/dam/noa/en_US/images/feature/featured-games/super-mario-odyssey.jpg" alt="Super Mario Odyssey">
                <div class="card-body">
                    <h5 class="card-title">Super Mario Odyssey</h5>
                    <p class="card-text">Acompanhe Mario em sua jornada pelo mundo em busca de Princess Peach.</p>
                    <a href="#" class="btn btn-custom">Jogar agora</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom">
                <img src="https://www.nintendo.com/content/dam/noa/en_US/images/feature/featured-games/splatoon-2.jpg" alt="Splatoon 2">
                <div class="card-body">
                    <h5 class="card-title">Splatoon 2</h5>
                    <p class="card-text">A batalha por territórios começa! Entre na diversão com sua tinta colorida.</p>
                    <a href="#" class="btn btn-custom">Jogar agora</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rodapé -->
<div class="footer">
    <p>&copy; 2025 Nintendo. Todos os direitos reservados.</p>
    <p><a href="#" class="text-white">Política de Privacidade</a> | <a href="#" class="text-white">Termos de Serviço</a></p>
</div>

<!-- CDN do Bootstrap 5 e JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
