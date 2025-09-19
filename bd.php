<?php
// Configurações do banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "desenvolvimento_sistemas";
$port = 3306;

try {
    // Cria a conexão PDO com charset UTF-8
    $dsn = "mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $conn = new PDO($dsn, $username, $password, $options);
    
    // Define o timezone
    $conn->exec("SET time_zone = '-03:00'");
    
} catch(PDOException $e) {
    // Em caso de erro, exibe uma página de erro personalizada
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Erro de Conexão</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            .error-container {
                background: rgba(255, 255, 255, 0.95);
                padding: 3rem;
                border-radius: 20px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                text-align: center;
                max-width: 500px;
                margin: 1rem;
            }
            .btn {
                border-radius: 50px;
                padding: 0.8rem 2rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="text-center mb-4">
                <i class="bi bi-database-x text-danger" style="font-size: 4rem;"></i>
            </div>
            <h1 class="text-danger mb-3">Erro de Conexão</h1>
            <p class="mb-4">
                Não foi possível conectar ao banco de dados. 
                Por favor, verifique se o servidor MySQL está rodando e tente novamente.
            </p>
            <div class="alert alert-danger" role="alert">
                <small><strong>Detalhes técnicos:</strong> <?= htmlspecialchars($e->getMessage()) ?></small>
            </div>
            <a href="index.php" class="btn btn-primary">
                <i class="bi bi-arrow-left me-2"></i>
                Voltar ao Início
            </a>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>