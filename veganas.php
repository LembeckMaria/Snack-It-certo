<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas Veganas - SnackIt</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <link rel="stylesheet" href="css/notificacoes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/23a7e280be.js" crossorigin="anonymous"></script>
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
                    <span></span>
                    <span></span>
                    <span></span>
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
            <h2>Receitas Veganas</h2>
            <p>Deliciosas opções sem ingredientes de origem animal para um estilo de vida mais consciente.</p>
        </div>
    </section>

    

    <section class="recipes-grid">
        <div class="container">
            <div class="recipe-card" id="hamburguer-feijao">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/beterrada.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>Hambúrguer de Feijão com Beterraba</h3>
                    <p>Um hambúrguer vegano delicioso e nutritivo, perfeito para qualquer refeição.</p>
                    <a href="Hamb%C3%BArguer-beterraba.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/estrogonofe-vegeta-1.jpg');"></div>
                <div class="recipe-content">
                    
                    <h3>Strogonoff vegano</h3>
                    <p>Um strogonoff vegano inovador, feito à base de cogumelos, ideal para surpreender no almoço de domingo com muito sabor e leveza.
</p>
                    <a href="strogonoff-vegano.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/Lasanha-vegetariana.jpg');"></div>
                <div class="recipe-content">
                    
                    <h3>Lasanha vegana</h3>
                    <p>Uma releitura da lasanha tradicional, agora em versão vegana, prática de preparar e deliciosa, ideal para agradar a todos à mesa — inclusive quem não consome produtos de origem animal.</p>
                    <a href="#" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/Vegan-Poke-Bowl-0619-I-1.jpg');"></div>
                <div class="recipe-content">
                    
                    <h3>Tofu Poke Bowl</h3>
                    <p>Um poke bowl vegano à base de tofu, saboroso e nutritivo, perfeito para quem busca praticidade e um jantar leve totalmente plant-based.</p>
                    <a href="#" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/espaguete-de-abobrinha-principal.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>Espaguete de abobrinha
</h3>
                    <p>Espaguete de abobrinha leve e nutritivo, servido al dente com molho de tomate caseiro.</p>
                    <a href="espaguete-abobrinha-fit.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/PAO-DE-QUEIJO-VEGANO.jpg');"></div>
                <div class="recipe-content">
                    
                    <h3>Pão de queijo vegano
</h3>
                    <p>Pão de queijo vegano feito com tofu e polvilhos, crocante por fora e macio por dentro. Uma versão prática, saborosa e sem ingredientes de origem animal.</p>
                    <a href="pao-de-queijo-inhame-fit.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>
        </div>
    </section>

     <section class="recipes-grid">
        <div class="container">
            <div class="recipe-card" id="hamburguer-feijao">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/caju.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>Manteiga de castanha de caju com coco

</h3>
                    <p>Trufas cremosas de castanha de caju e coco, rápidas de preparar e saudáveis.</p>
                    <a href="maneitga-caju-coco.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/bobo-vegano.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>Bobó de palmito</h3>
                    <p>Creme de mandioca com palmito e temperos aromáticos, saboroso e fácil de preparar.</p>
                    <a href="#" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/carne-moida-vegana.jpg');"></div>
                <div class="recipe-content">
                    
                    <h3>Carne moida vegana
</h3>
                    <p>Carne moída vegana de soja, temperada e refogada, prática e saborosa para diversas receitas.</p>
                    <a href="#" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/hamburguer-de-grao-de-bico.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>Hambúrguer de grão-de-bico
</h3>
                    <p>Hambúrguer de grão-de-bico com cogumelos e molho de castanhas, nutritivo, vegano e cheio de sabor.</p>
                    <a href="#" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/pure-de-batata-sem-erro.avif');"></div>
                <div class="recipe-content">
                    
                    <h3>Purê de batata sem leite:
</h3>
                    <p>Purê de batata vegano é fácil, feito com água e azeite, e tão saboroso quanto o tradicional.</p>
                    <a href="espaguete-abobrinha-fit.html" class="btn-text">Ver Receita Completa</a>
                </div>
            </div>

            <div class="recipe-card">
                <i class="fa-solid fa-heart heart-btn"></i>
                <div class="recipe-img" style="background-image: url('images/feijoada-vegana-portal.webp');"></div>
                <div class="recipe-content">
                    
                    <h3>
Feijoada vegana
</h3>
                    <p>Salada de feijão-branco é nutritiva e prática, combinando legumes, brócolis, milho e azeitonas, perfeita como acompanhamento ou prato leve.</p>
                    <a href="pao-de-queijo-inhame-fit.html" class="btn-text">Ver Receita Completa</a>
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
                        <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fa-brands fa-google"></i></a>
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
