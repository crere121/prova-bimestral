<?php
require_once 'bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recebe e valida os dados
    $nome = trim($_POST['nome'] ?? '');
    $melhor_professor = $_POST['melhor_professor'] ?? '';
    $tecnologias = $_POST['tecnologias'] ?? [];
    $atividades = $_POST['atividades'] ?? [];
    $vai_continuar = $_POST['vai_continuar'] ?? '';
    $vai_fazer_faculdade = $_POST['vai_fazer_faculdade'] ?? '';
    $vai_fazer_curso = $_POST['vai_fazer_curso'] ?? '';

    // Validação básica
    if ($nome === '' || $melhor_professor === '' || $vai_continuar === '' || $vai_fazer_faculdade === '' || $vai_fazer_curso === '') {
        die("
        <!DOCTYPE html>
        <html lang='pt-BR'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <title>Erro - Campos obrigatórios</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
            <link rel='stylesheet' href='styles.css'>
        </head>
        <body class='d-flex align-items-center justify-content-center min-vh-100'>
            <div class='thankyou-container'>
                <h1 class='text-danger'><i class='bi bi-exclamation-triangle-fill me-2'></i>Ops!</h1>
                <p>Por favor, preencha todos os campos obrigatórios.</p>
                <a href='quiz.php' class='btn btn-primary'>Voltar ao Quiz</a>
            </div>
        </body>
        </html>
        ");
    }

    // Concatena arrays checkbox em string separada por vírgula ou NULL se vazio
    $tecnologias_str = !empty($tecnologias) ? implode(", ", $tecnologias) : null;
    $atividades_str = !empty($atividades) ? implode(", ", $atividades) : null;

    try {
        $stmt = $conn->prepare("INSERT INTO respostas_quiz (nome, melhor_professor, tecnologias, atividades, vai_continuar, vai_fazer_faculdade, vai_fazer_curso) VALUES (:nome, :melhor_professor, :tecnologias, :atividades, :vai_continuar, :vai_fazer_faculdade, :vai_fazer_curso)");
        
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':melhor_professor', $melhor_professor);
        $stmt->bindParam(':tecnologias', $tecnologias_str);
        $stmt->bindParam(':atividades', $atividades_str);
        $stmt->bindParam(':vai_continuar', $vai_continuar);
        $stmt->bindParam(':vai_fazer_faculdade', $vai_fazer_faculdade);
        $stmt->bindParam(':vai_fazer_curso', $vai_fazer_curso);
        
        $stmt->execute();

        // Página de agradecimento
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1" />
            <title>Obrigado - Quiz Enviado!</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
            <link rel="stylesheet" href="styles.css" />
        </head>
        <body class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="thankyou-container">
                <div class="text-center mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                </div>
                <h1 class="text-success mb-4">
                    Obrigado, <?=htmlspecialchars($nome)?>!
                </h1>
                <p class="lead mb-4">
                    <i class="bi bi-envelope-check me-2"></i>
                    Suas respostas foram enviadas com sucesso e salvas no sistema.
                </p>
                
                <div class="bg-light p-4 rounded mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Resumo das suas respostas:
                    </h5>
                    <p><strong>Melhor professor:</strong> <?=htmlspecialchars($melhor_professor)?></p>
                    <p><strong>Tecnologias favoritas:</strong> <?=htmlspecialchars($tecnologias_str ?? 'Nenhuma selecionada')?></p>
                    <p><strong>Atividades que faz:</strong> <?=htmlspecialchars($atividades_str ?? 'Nenhuma selecionada')?></p>
                    <p><strong>Vai continuar na profissão:</strong> <?=htmlspecialchars($vai_continuar)?></p>
                    <p><strong>Vai fazer faculdade:</strong> <?=htmlspecialchars($vai_fazer_faculdade)?></p>
                    <p><strong>Vai fazer curso:</strong> <?=htmlspecialchars($vai_fazer_curso)?></p>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                    <a href="index.php" class="btn btn-primary">
                        <i class="bi bi-house-fill me-2"></i>
                        Página Inicial
                    </a>
                    <a href="experiencia.php" class="btn btn-secondary">
                        <i class="bi bi-person-workspace me-2"></i>
                        Experiência
                    </a>
                    <a href="quiz.php" class="btn btn-success">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Fazer Quiz Novamente
                    </a>
                </div>

                <div class="mt-4 text-center">
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>
                        Resposta enviada em: <?=date('d/m/Y H:i:s')?>
                    </small>
                </div>
            </div>

            <script>
                // Efeito de confetti para celebrar
                setTimeout(function() {
                    document.body.insertAdjacentHTML('beforeend', `
                        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="pointer-events: none; z-index: 9999;">
                            <div class="text-success" style="animation: pulse 2s ease-in-out;">
                                <i class="bi bi-emoji-smile" style="font-size: 5rem; opacity: 0.3;"></i>
                            </div>
                        </div>
                    `);
                }, 500);
            </script>
        </body>
        </html>
        <?php
        exit;
    } catch (PDOException $e) {
        ?>
        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Erro no Sistema</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
            <link rel="stylesheet" href="styles.css">
        </head>
        <body class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="thankyou-container">
                <div class="text-center mb-4">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 4rem;"></i>
                </div>
                <h1 class="text-danger mb-4">Erro no Sistema</h1>
                <p class="mb-4">Ocorreu um erro ao salvar suas respostas. Por favor, tente novamente.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="quiz.php" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Voltar ao Quiz
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-house-fill me-2"></i>
                        Página Inicial
                    </a>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Código do erro: <?=htmlspecialchars($e->getCode())?></small>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
} else {
    // Se não for POST, redireciona para o quiz
    header("Location: quiz.php");
    exit;
}
?>