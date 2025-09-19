<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Minha Experiência</title>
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
                        <a class="nav-link" href="index.php">
                            <i class="bi bi-house-fill me-1"></i>Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="experiencia.php">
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
                <i class="bi bi-journal-bookmark-fill me-3"></i>
                Minha Experiência no Curso
            </h1>
            <p class="lead">
                Compartilho aqui um pouco da minha trajetória e aprendizados durante o curso de desenvolvimento de sistemas.
            </p>
        </div>
    </section>

    <!-- Conteúdo da Experiência -->
    <div class="container">
        <div class="content-card experience-text">
            <div class="row">
                <div class="col-12">
                    <h3 class="text-primary mb-4">
                        <i class="bi bi-calendar-check me-2"></i>
                        Primeiro Ano - Uma Base Sólida
                    </h3>
                    <p class="mb-4">
                        No primeiro ano, a experiência foi relativamente tranquila, pois tivemos um professor muito bom que nos guiou bem. 
                        Infelizmente, ele precisou se afastar, e um novo professor, de outra área, assumiu as aulas. Como ele não era 
                        focado em desenvolvimento de sistemas, acabamos "perdendo" um pouco o ritmo. Mesmo assim, conseguimos manter o foco, 
                        pois aquele professor nos ensinou várias coisas importantes e nos fez desenvolver uma maquete muito boa.
                    </p>

                    <h3 class="text-warning mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Segundo Ano - O Desafio Real
                    </h3>
                    <p class="mb-4">
                        No segundo ano, as coisas ficaram mais difíceis. A programação começou a ser abordada de forma mais intensa, 
                        e a professora era bastante rígida, buscando nos preparar para o futuro. Ela quase fez a turma toda repetir o ano. 
                        Além dela, tivemos outro professor mais tranquilo, mas que gostava de fazer pegadinhas nas provas, o que deixava 
                        muitos alunos confusos.
                    </p>

                    <h3 class="text-info mb-4">
                        <i class="bi bi-laptop me-2"></i>
                        Terceiro Ano - Aprendizado Autônomo
                    </h3>
                    <p class="mb-4">
                        No terceiro ano, passamos bastante tempo sem professor, mas continuamos aprendendo várias coisas sobre 
                        programação e lógica. Foi um período de muito aprendizado autônomo e trabalho em equipe.
                    </p>

                    <div class="bg-light p-4 rounded-3 mt-5">
                        <h3 class="text-success mb-4">
                            <i class="bi bi-check-circle me-2"></i>
                            Conclusão e Reflexões
                        </h3>
                        <p class="mb-0">
                            Em conclusão, aprendi bastante sobre lógica de programação, que é uma habilidade que vai além da programação em si. 
                            Com as aulas que tive, acredito que não chegarei 100% despreparado para o mercado de trabalho, pois adquiri uma boa base, 
                            principalmente graças ao terceiro ano.
                        </p>
                    </div>

                    <div class="row mt-5">
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-4 bg-primary text-white rounded">
                                <i class="bi bi-award display-4"></i>
                                <h5 class="mt-3">Lógica de Programação</h5>
                                <p class="mb-0">Base sólida adquirida</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-4 bg-info text-white rounded">
                                <i class="bi bi-people display-4"></i>
                                <h5 class="mt-3">Trabalho em Equipe</h5>
                                <p class="mb-0">Desenvolvido ao longo do curso</p>
                            </div>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="p-4 bg-success text-white rounded">
                                <i class="bi bi-lightbulb display-4"></i>
                                <h5 class="mt-3">Aprendizado Contínuo</h5>
                                <p class="mb-0">Preparado para o mercado</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="quiz.php" class="btn btn-primary btn-center">
                            <i class="bi bi-arrow-right me-2"></i>
                            Próxima página: Quiz
                        </a>
                    </div>
                </div>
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