<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Quiz de Desenvolvimento de Sistemas</title>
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
                        <a class="nav-link" href="experiencia.php">
                            <i class="bi bi-person-workspace me-1"></i>Experiência
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="quiz.php">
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
                <i class="bi bi-clipboard-check me-3"></i>
                Quiz de Desenvolvimento de Sistemas
            </h1>
            <p class="lead">Teste seus conhecimentos e compartilhe suas opiniões!</p>
        </div>
    </section>

    <!-- Quiz Form -->
    <div class="container">
        <div class="content-card quiz-container">
            <form action="salvarquiz.php" method="post" novalidate>
                <!-- Nome -->
                <div class="question-block">
                    <h3><i class="bi bi-person-fill me-2"></i>Qual é o seu nome?</h3>
                    <div class="mb-3">
                        <input type="text" class="form-control" id="nome" name="nome" required 
                               placeholder="Digite seu nome completo" style="max-width: 400px;">
                        <div class="invalid-feedback">
                            Por favor, digite seu nome.
                        </div>
                    </div>
                </div>

                <!-- Melhor Professor -->
                <div class="question-block">
                    <h3><i class="bi bi-mortarboard-fill me-2"></i>1. Quem foi o melhor professor?</h3>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="melhor_professor" id="prof_clevinton" value="Clevinton" required>
                        <label class="form-check-label" for="prof_clevinton">
                            <i class="bi bi-person-check me-2"></i>Clevinton
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="melhor_professor" id="prof_allison" value="Allison">
                        <label class="form-check-label" for="prof_allison">
                            <i class="bi bi-person-check me-2"></i>Allison
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="melhor_professor" id="prof_monica_jesus" value="Monica / Jesus">
                        <label class="form-check-label" for="prof_monica_jesus">
                            <i class="bi bi-person-check me-2"></i>Monica / Jesus
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="melhor_professor" id="prof_alexandre" value="Alexandre">
                        <label class="form-check-label" for="prof_alexandre">
                            <i class="bi bi-person-check me-2"></i>Alexandre
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="melhor_professor" id="prof_jesus" value="Jesus">
                        <label class="form-check-label" for="prof_jesus">
                            <i class="bi bi-person-check me-2"></i>Jesus
                        </label>
                    </div>
                </div>

                <!-- Tecnologias -->
                <div class="question-block">
                    <h3><i class="bi bi-gear-fill me-2"></i>2. Quais dessas tecnologias você mais gosta? (marque todas que quiser)</h3>
                    <div class="checkbox-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_html" value="HTML">
                            <label class="form-check-label" for="tech_html">
                                <i class="bi bi-filetype-html me-2 text-danger"></i>HTML
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_css" value="CSS / Bootstrap">
                            <label class="form-check-label" for="tech_css">
                                <i class="bi bi-palette me-2 text-primary"></i>CSS / Bootstrap
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_js" value="JavaScript">
                            <label class="form-check-label" for="tech_js">
                                <i class="bi bi-filetype-js me-2 text-warning"></i>JavaScript
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_php" value="PHP">
                            <label class="form-check-label" for="tech_php">
                                <i class="bi bi-filetype-php me-2 text-info"></i>PHP
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_mysql" value="MySQL">
                            <label class="form-check-label" for="tech_mysql">
                                <i class="bi bi-database me-2 text-success"></i>MySQL
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="tecnologias[]" id="tech_git" value="Git / GitHub">
                            <label class="form-check-label" for="tech_git">
                                <i class="bi bi-github me-2 text-dark"></i>Git / GitHub
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Atividades -->
                <div class="question-block">
                    <h3><i class="bi bi-list-check me-2"></i>3. Quais dessas atividades você costuma fazer? (marque todas que quiser)</h3>
                    <div class="checkbox-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="atividades[]" id="ativ_coding" value="Programar">
                            <label class="form-check-label" for="ativ_coding">
                                <i class="bi bi-code me-2"></i>Programar
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="atividades[]" id="ativ_debug" value="Debuggar">
                            <label class="form-check-label" for="ativ_debug">
                                <i class="bi bi-bug me-2"></i>Debuggar
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="atividades[]" id="ativ_git" value="Usar Git">
                            <label class="form-check-label" for="ativ_git">
                                <i class="bi bi-git me-2"></i>Usar Git
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="atividades[]" id="ativ_estudar" value="Estudar">
                            <label class="form-check-label" for="ativ_estudar">
                                <i class="bi bi-book me-2"></i>Estudar
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="atividades[]" id="ativ_outros" value="Outros">
                            <label class="form-check-label" for="ativ_outros">
                                <i class="bi bi-three-dots me-2"></i>Outros
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Perguntas Finais -->
                <div class="question-block">
                    <h3><i class="bi bi-question-circle me-2"></i>4. Perguntas finais</h3>
                    
                    <div class="mb-4">
                        <label for="vai_continuar" class="form-label">
                            <i class="bi bi-arrow-right-circle me-2"></i>Vai continuar na profissão?
                        </label>
                        <select class="form-select" id="vai_continuar" name="vai_continuar" required>
                            <option value="" disabled selected>Selecione uma opção</option>
                            <option value="Sim">✅ Sim</option>
                            <option value="Não">❌ Não</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="vai_fazer_faculdade" class="form-label">
                            <i class="bi bi-mortarboard me-2"></i>Vai fazer faculdade?
                        </label>
                        <select class="form-select" id="vai_fazer_faculdade" name="vai_fazer_faculdade" required>
                            <option value="" disabled selected>Selecione uma opção</option>
                            <option value="Sim">🎓 Sim</option>
                            <option value="Não">❌ Não</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="vai_fazer_curso" class="form-label">
                            <i class="bi bi-journal-bookmark me-2"></i>Vai fazer curso?
                        </label>
                        <select class="form-select" id="vai_fazer_curso" name="vai_fazer_curso" required>
                            <option value="" disabled selected>Selecione uma opção</option>
                            <option value="Sim">📚 Sim</option>
                            <option value="Não">❌ Não</option>
                        </select>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-center">
                        <i class="bi bi-send me-2"></i>
                        Enviar Respostas
                    </button>
                </div>
            </form>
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
    <script>
        // Validação do formulário
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
</body>
</html>