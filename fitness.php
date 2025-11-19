<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas Fitness - SnackIt</title>

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <link rel="stylesheet" href="css/notificacoes.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">

    <script src="https://kit.fontawesome.com/23a7e280be.js" crossorigin="anonymous"></script>

    <!-- Favoritar -->
    <link rel="stylesheet" href="favoritar/favoritar.css">
    <script src="js/notificacoes.js"></script>
    <script src="favoritar/favoritar.js" defer></script>
</head>

<body>
<?php include 'includes/flash_messages.php'; ?>
<header>
    <div class="container">
        <div class="logo">
            <img src="images/logo_snack_it.png" alt="">
        </div>
        <nav>
            <button class="mobile-menu-btn">
                <span></span><span></span><span></span>
            </button>
            <ul class="menu">
                <li><a href="filmes-series.php">Filmes & Séries</a></li>
                <li><a href="veganas.php">Veganas</a></li>
                <li><a href="fitness.php">Fitness</a></li>
                <li><a href="originais.php">Originais</a></li>
                <li><a href="sobre.php"><i class="fa-solid fa-question"></i></a></li>
                <li><a href="index.php" class="active"><i class="fa-solid fa-house"></i></a></li>
                <li><a href="login.php" class="active"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="page-header">
    <div class="container">
        <h2>Receitas Fitness</h2>
        <p>Opções saudáveis e nutritivas para quem busca uma alimentação equilibrada.</p>
    </div>
</section>


<section class="recipes-grid">
    <div class="container">

        <div class="recipe-card">
            <i class="fa-solid fa-heart heart-btn"></i>
            <div class="recipe-img" style="background-image: url('images/strogonoff-fitness.webp');"></div>
            <div class="recipe-content">
                <h3>Strogonoff com Batata-Doce</h3>
                <p>Receita leve usando iogurte no lugar do creme de leite.</p>
                <a href="strogonoff-fit-batata-doce.html" class="btn-text">Ver Receita Completa</a>
            </div>
        </div>

        <div class="recipe-card">
            <i class="fa-solid fa-heart heart-btn"></i>
            <div class="recipe-img" style="background-image: url('images/omelette.jpg');"></div>
            <div class="recipe-content">
                <h3>Omelete Rápido</h3>
                <p>Simples, leve e pronto em minutos.</p>
                <a href="omelete-rapido-fit.html" class="btn-text">Ver Receita Completa</a>
            </div>
        </div>

        <div class="recipe-card">
            <i class="fa-solid fa-heart heart-btn"></i>
            <div class="recipe-img" style="background-image: url('images/quibe-abobora.png');"></div>
            <div class="recipe-content">
                <h3>Quibe de Abóbora</h3>
                <p>Leve, saboroso e cheio de fibras.</p>
                <a href="quibe.abobora-fit.html" class="btn-text">Ver Receita Completa</a>
            </div>
        </div>

    </div>
</section>


<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">
                <h2>ReceitasGourmet</h2>
                <p>Receitas especiais para todos os gostos</p>
            </div>

            <div class="footer-links">
                <h3>Links Rápidos</h3>
                <ul>
                    <li><a href="index.php">Início</a></li>
                    <li><a href="filmes-series.php">Filmes & Séries</a></li>
                    <li><a href="veganas.php">Veganas</a></li>
                    <li><a href="fitness.php">Fitness</a></li>
                    <li><a href="originais.php">Originais</a></li>
                    <li><a href="sobre.php">Sobre</a></li>
                </ul>
            </div>

            <div class="footer-social">
                <h3>Redes Sociais</h3>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-google"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 ReceitasGourmet. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
<script src="js/dark-mode.js"></script>

</body>
</html>
