<?php
include "Login_PHP/conexao.php";

// Carrega todas as receitas
$sql = $conn->prepare("
    SELECT id_receita, titulo, descricao, foto
    FROM receitas 
");
$sql->execute();
$result = $sql->get_result();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receitas de Filmes e Séries - SnackIt</title>

    <script src="https://kit.fontawesome.com/23a7e280be.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <link rel="stylesheet" href="css/notificacoes.css">
    <link rel="stylesheet" href="favoritar/favoritar.css">
    <script src="js/notificacoes.js"></script>
    <script src="favoritar/favoritar.js" defer></script>
   
</head>
<body>
    <?php include 'includes/flash_messaages.php'; ?>
<header>
    <div class="container">
        <div class="logo">
            <img src="images/logo_snack_it.png" alt="">
        </div>

        <nav>
            <ul class="menu">
                <li><a href="filmes-series.php" class="active">Filmes & Séries</a></li>
                <li><a href="veganas.php">Veganas</a></li>
                <li><a href="fitness.php">Fitness</a></li>
                <li><a href="originais.php">Originais</a></li>
                <li><a href="sobre.php"><i class="fa-solid fa-question"></i></a></li>
                <li><a href="index.php"><i class="fa-solid fa-house"></i></a></li>
                <li><a href="login.php"><i class="fa-solid fa-user"></i></a></li>
            </ul>
        </nav>
    </div>
</header>


<section class="page-header">
    <div class="container">
        <h2>Receitas Inspiradas em Filmes e Séries</h2>
        <p>Descubra deliciosas receitas famosas da cultura pop.</p>
    </div>
</section>


<section class="recipes-grid">
    <div class="container">

        <?php while ($receita = $result->fetch_assoc()): 
    // Aplica a correção de imagem se o ID estiver no mapeamento
    if (isset($correcao_imagens[$receita['id_receita']])) {
        $receita['foto'] = $correcao_imagens[$receita['id_receita']];
    }
?>
        
  <div class="recipe-card">
            <!-- Coração de Favoritar -->
            <i class="fa-solid fa-heart heart-btn"
               data-id="<?php echo $receita['id_receita']; ?>">
            </i>

            <div class="recipe-img" 
               style="background-image: url('./images/<?php echo $receita['foto']; ?>');">
            </div>

            <div class="recipe-content">
                <h3><?php echo $receita['titulo']; ?></h3>
                <p><?php echo $receita['descricao']; ?></p>
                <a href="receita.php?id=<?php echo $receita['id_receita']; ?>" class="btn-text">
                    Ver Receita Completa
                </a>
            </div>
        </div>
        <?php endwhile; ?>

    </div>
</section>


<footer>
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; 2025 SnackIt. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>


<script src="js/dark-mode.js"></script>

</body>
</html>
