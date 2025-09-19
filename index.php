<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>O que é o Desenvolvimento de Sistemas</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="styles.css" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-code-slash me-2"></i>Dev Sistemas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">
                            <i class="bi bi-house-fill me-1"></i>Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="experiencia.php">
                            <i class="bi bi-person-workspace me-1"></i>Experiência
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="quiz.php">
                            <i class="bi bi-question-circle me-1"></i>Quiz
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">
                <i class="bi bi-gear-fill me-3"></i>
                O que é Desenvolvimento de Sistemas?
            </h1>
            <p class="lead mb-5">
                Desenvolvimento de sistemas é o processo de planejar, criar, testar e manter softwares que atendem às necessidades de usuários e empresas. 
                Envolve diversas etapas, desde a análise do problema até a entrega da solução final.
            </p>
            <p class="fs-5">
                Para construir sistemas, utilizamos várias linguagens de programação e tecnologias. 
                Abaixo, veja alguns exemplos simples para contextualizar:
            </p>
        </div>
    </section>

    <!-- Conteúdo Principal -->
    <div class="container">
        <div class="content-card">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h4 class="text-primary mb-3">
                        <i class="bi bi-file-earmark-code me-2"></i>
                        Exemplo básico em HTML
                    </h4>
                    <p class="text-muted">Estrutura básica de uma página web:</p>
                    <pre><code>&lt;!DOCTYPE html&gt;
&lt;html&gt;
  &lt;head&gt;
    &lt;title&gt;Minha Página&lt;/title&gt;
  &lt;/head&gt;
  &lt;body&gt;
    &lt;h1&gt;Olá, mundo!&lt;/h1&gt;
  &lt;/body&gt;
&lt;/html&gt;</code></pre>
                </div>

                <div class="col-md-6 mb-4">
                    <h4 class="text-primary mb-3">
                        <i class="bi bi-filetype-php me-2"></i>
                        Exemplo simples em PHP
                    </h4>
                    <p class="text-muted">Script básico para exibir texto:</p>
                    <pre><code>&lt;?php
echo "Olá, mundo!";
echo "&lt;br&gt;";
echo "Bem-vindo ao PHP!";
?&gt;</code></pre>
                </div>

                <div class="col-md-6 mb-4">
                    <h4 class="text-primary mb-3">
                        <i class="bi bi-filetype-js me-2"></i>
                        Exemplo em JavaScript
                    </h4>
                    <p class="text-muted">Adicionando interatividade à página:</p>
                    <pre><code>&lt;script&gt;
function saudar() {
    alert("Bem-vindo ao desenvolvimento!");
}

document.addEventListener("DOMContentLoaded", saudar);
&lt;/script&gt;</code></pre>
                </div>

                <div class="col-md-6 mb-4">
                    <h4 class="text-primary mb-3">
                        <i class="bi bi-database me-2"></i>
                        Consulta SQL (MySQL)
                    </h4>
                    <p class="text-muted">Buscando dados no banco:</p>
                    <pre><code>SELECT nome, email 
FROM usuarios 
WHERE ativo = 1 
ORDER BY nome;</code></pre>
                </div>
            </div>

            <div class="text-center mt-5">
                <h3 class="text-primary mb-4">Principais Tecnologias</h3>
                <div class="row">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-filetype-html display-6 text-danger"></i>
                            <p class="mt-2 mb-0 fw-bold">HTML/CSS</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-filetype-js display-6 text-warning"></i>
                            <p class="mt-2 mb-0 fw-bold">JavaScript</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-filetype-php display-6 text-info"></i>
                            <p class="mt-2 mb-0 fw-bold">PHP</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="p-3 bg-light rounded">
                            <i class="bi bi-database display-6 text-success"></i>
                            <p class="mt-2 mb-0 fw-bold">MySQL</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="experiencia.php" class="btn btn-primary btn-center">
                    <i class="bi bi-arrow-right me-2"></i>
                    Próxima página: Minha experiência
                </a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p class="mb-0">
                <i class="bi bi-code-square me-2"></i>
                &copy; 2025 Desenvolvimento de Sistemas. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>