<?php include 'includes/flash_messages.php'; ?>
<!DOCTYPE html>

<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Cadastro - SnackIt</title>

    <!-- Estilos -->
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dark-mode.css">
    <link rel="stylesheet" href="css/notificacoes.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap"
        rel="stylesheet">

    <!-- Ícones Font Awesome -->
    <script src="https://kit.fontawesome.com/23a7e280be.js" crossorigin="anonymous"></script>

    <style>
        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        /* Estilos para a barra de confiabilidade de senha */
        #password-strength {
            margin-top: 5px;
            font-size: 0.85rem;
            color: #666;
        }

        #password-strength-bar {
            height: 8px;
            border-radius: 4px;
            margin-top: 4px;
            background-color: #eee;
            overflow: hidden;
        }

        #password-strength-bar div {
            height: 100%;
            width: 0;
            transition: width 0.3s ease, background-color 0.3s ease;
        }
    </style>
</head>

<body>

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
                    <li><a href="index.php"><i class="fa-solid fa-house"></i></a></li>
                    <li><a href="login.php" class="active"><i class="fa-solid fa-user"></i></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="login">
        <div class="login-container">
            <div class="login-box">

                <!-- LOGIN -->
                <div id="login-form" class="form-container active">
                    <h2>Login</h2>
                    <form action="Login_PHP/login.php" method="POST">
                        <input type="text" name="nome_usuario" placeholder="Usuário" required />
                        <input type="password" name="senha" placeholder="Senha" required />
                        <div class="options">
                            <a href="#">Esqueceu a <strong>senha?</strong></a>
                        </div>
                        <button type="submit">Log in</button>
                    </form>
                    <p class="signup-text">Não tem uma conta? <a href="#" id="show-register">Registre-se</a></p>
                </div>

                <!-- CADASTRO -->
                <div id="register-form" class="form-container">
                    <h2>Cadastro</h2>
                    <form action="Login_PHP/cadastrar.php" method="POST" enctype="multipart/form-data">
                        <input type="text " name="nome_usuario" placeholder="Usuário" required />
                        <input type="password" name="senha" id="senha-cadastro" placeholder="Senha" required />
                        <div id="password-strength">
                            <div id="password-strength-bar">
                                <div id="strength-indicator"></div>
                            </div>
                            <span id="strength-text"></span>
                        </div>

                        <button type="submit">Cadastrar</button>
                    </form>
                    <p class="signup-text">Já tem conta? <a href="#" id="show-login">Voltar para login</a></p>
                </div>

            </div>
        </div>
    </div>

    <script>
        const loginForm = document.getElementById("login-form");
        const registerForm = document.getElementById("register-form");
        const showRegister = document.getElementById("show-register");
        const showLogin = document.getElementById("show-login");

        showRegister.addEventListener("click", (e) => {
            e.preventDefault();
            loginForm.classList.remove("active");
            registerForm.classList.add("active");
        });

        const senhaInput = document.getElementById("senha-cadastro");
        const strengthIndicator = document.getElementById("strength-indicator");
        const strengthText = document.getElementById("strength-text");

        senhaInput.addEventListener("input", () => {
            const senha = senhaInput.value;
            let strength = 0;

            if (senha.length >= 8) strength++;
            if (senha.match(/[a-z]/)) strength++;
            if (senha.match(/[A-Z]/)) strength++;
            if (senha.match(/[0-9]/)) strength++;
            if (senha.match(/[^a-zA-Z0-9]/)) strength++;

            let strengthTextValue = "";
            let strengthColor = "";
            let strengthWidth = 0;

            switch (strength) {
                case 0:
                    strengthTextValue = "";
                    strengthColor = "transparent";
                    strengthWidth = 0;
                    break;
                case 1:
                    strengthTextValue = "Muito Fraca";
                    strengthColor = "#ff4d4d";
                    strengthWidth = 20;
                    break;
                case 2:
                    strengthTextValue = "Fraca";
                    strengthColor = "#ff9933";
                    strengthWidth = 40;
                    break;
                case 3:
                    strengthTextValue = "Média";
                    strengthColor = "#ffff33";
                    strengthWidth = 60;
                    break;
                case 4:
                    strengthTextValue = "Forte";
                    strengthColor = "#99ff33";
                    strengthWidth = 80;
                    break;
                case 5:
                    strengthTextValue = "Muito Forte";
                    strengthColor = "#33cc33";
                    strengthWidth = 100;
                    break;
            }

            strengthIndicator.style.width = `${strengthWidth}%`;
            strengthIndicator.style.backgroundColor = strengthColor;
            strengthText.textContent = strengthTextValue ? `Força: ${strengthTextValue}` : '';
        });

        showLogin.addEventListener("click", (e) => {
            e.preventDefault();
            registerForm.classList.remove("active");
            loginForm.classList.add("active");
        });

    </script>
    

    <!-- Scripts -->
    <script src="js/notificacoes.js"></script>
    <script src="js/script.js"></script>
    <script src="js/dark-mode.js"></script>
</body>

</html>