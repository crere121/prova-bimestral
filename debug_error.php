<?php
require_once 'bd.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Debug - Erro 42S22</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .success { color: green; background: #e8f5e8; padding: 10px; margin: 10px 0; }
        .error { color: red; background: #ffe8e8; padding: 10px; margin: 10px 0; }
        .info { background: #e8f4fd; padding: 10px; margin: 10px 0; }
        pre { background: #f5f5f5; padding: 15px; overflow-x: auto; }
    </style>
</head>
<body>";

echo "<h1>🔍 Debug - Identificando o Erro 42S22</h1>";

try {
    // 1. Verificar se a tabela existe
    echo "<h2>1. Verificando se a tabela existe...</h2>";
    $stmt = $conn->query("SHOW TABLES LIKE 'respostas_quiz'");
    if ($stmt->rowCount() > 0) {
        echo "<div class='success'>✅ Tabela 'respostas_quiz' encontrada</div>";
    } else {
        echo "<div class='error'>❌ Tabela 'respostas_quiz' NÃO existe!</div>";
        echo "<p>Execute o script SQL primeiro!</p>";
        exit;
    }

    // 2. Mostrar estrutura atual da tabela
    echo "<h2>2. Estrutura atual da tabela:</h2>";
    $stmt = $conn->query("DESCRIBE respostas_quiz");
    $columns = $stmt->fetchAll();
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Chave</th></tr>";
    
    $existing_columns = [];
    foreach ($columns as $col) {
        $existing_columns[] = $col['Field'];
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";

    // 3. Verificar campos que o PHP está tentando inserir
    echo "<h2>3. Verificando compatibilidade com o código PHP:</h2>";
    $required_fields = ['nome', 'melhor_professor', 'tecnologias', 'atividades', 'vai_continuar', 'vai_fazer_faculdade', 'vai_fazer_curso'];
    
    echo "<ul>";
    $missing_fields = [];
    foreach ($required_fields as $field) {
        if (in_array($field, $existing_columns)) {
            echo "<li style='color: green;'>✅ $field</li>";
        } else {
            echo "<li style='color: red;'>❌ $field (FALTANDO)</li>";
            $missing_fields[] = $field;
        }
    }
    echo "</ul>";

    if (!empty($missing_fields)) {
        echo "<div class='error'>";
        echo "<h3>⚠️ Campos faltando na tabela:</h3>";
        echo "<p>" . implode(', ', $missing_fields) . "</p>";
        echo "</div>";
        
        // Gerar comandos SQL para adicionar campos
        echo "<h3>📝 Comandos SQL para corrigir:</h3>";
        echo "<pre>";
        foreach ($missing_fields as $field) {
            switch ($field) {
                case 'nome':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN nome VARCHAR(255) NOT NULL;\n";
                    break;
                case 'melhor_professor':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN melhor_professor VARCHAR(255) NOT NULL;\n";
                    break;
                case 'tecnologias':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN tecnologias TEXT NULL;\n";
                    break;
                case 'atividades':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN atividades TEXT NULL;\n";
                    break;
                case 'vai_continuar':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN vai_continuar ENUM('Sim','Não') NOT NULL;\n";
                    break;
                case 'vai_fazer_faculdade':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN vai_fazer_faculdade ENUM('Sim','Não') NOT NULL;\n";
                    break;
                case 'vai_fazer_curso':
                    echo "ALTER TABLE respostas_quiz ADD COLUMN vai_fazer_curso ENUM('Sim','Não') NOT NULL;\n";
                    break;
            }
        }
        echo "</pre>";
    }

    // 4. Testar a query exata do código
    echo "<h2>4. Testando a query do código PHP:</h2>";
    echo "<div class='info'>";
    echo "<strong>Query que está sendo executada:</strong><br>";
    echo "<pre>INSERT INTO respostas_quiz (nome, melhor_professor, tecnologias, atividades, vai_continuar, vai_fazer_faculdade, vai_fazer_curso) VALUES (:nome, :melhor_professor, :tecnologias, :atividades, :vai_continuar, :vai_fazer_faculdade, :vai_fazer_curso)</pre>";
    echo "</div>";
    
    // Tentar preparar a query para ver se dá erro
    try {
        $test_stmt = $conn->prepare("INSERT INTO respostas_quiz (nome, melhor_professor, tecnologias, atividades, vai_continuar, vai_fazer_faculdade, vai_fazer_curso) VALUES (:nome, :melhor_professor, :tecnologias, :atividades, :vai_continuar, :vai_fazer_faculdade, :vai_fazer_curso)");
        echo "<div class='success'>✅ Query preparada com sucesso! Estrutura está correta.</div>";
        
        // Se chegou até aqui, vamos testar uma inserção fake
        echo "<h2>5. Teste de inserção:</h2>";
        $test_stmt->bindValue(':nome', 'Teste Debug');
        $test_stmt->bindValue(':melhor_professor', 'Clevinton');
        $test_stmt->bindValue(':tecnologias', 'HTML, CSS');
        $test_stmt->bindValue(':atividades', 'Programar');
        $test_stmt->bindValue(':vai_continuar', 'Sim');
        $test_stmt->bindValue(':vai_fazer_faculdade', 'Sim');
        $test_stmt->bindValue(':vai_fazer_curso', 'Sim');
        
        if ($test_stmt->execute()) {
            echo "<div class='success'>✅ Inserção de teste realizada com sucesso!</div>";
            echo "<p>O problema pode estar no código do formulário ou na validação.</p>";
            
            // Deletar o registro de teste
            $conn->exec("DELETE FROM respostas_quiz WHERE nome = 'Teste Debug'");
        }
        
    } catch (PDOException $e) {
        echo "<div class='error'>";
        echo "<h3>❌ Erro ao preparar/executar query:</h3>";
        echo "<p><strong>Código:</strong> " . $e->getCode() . "</p>";
        echo "<p><strong>Mensagem:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
    }

} catch (PDOException $e) {
    echo "<div class='error'>";
    echo "<h3>❌ Erro geral:</h3>";
    echo "<p><strong>Código:</strong> " . $e->getCode() . "</p>";
    echo "<p><strong>Mensagem:</strong> " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</body></html>";
?>