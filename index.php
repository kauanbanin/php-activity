<?php
// Incluir o arquivo de conexão. Isso nos dá acesso à variável $pdo
require 'conexao.php';

// Verificar se o formulário foi enviado (método POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Receber e sanitizar os dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    // 2. Preparar a instrução SQL para inserção
    // Usamos '?' como placeholders para evitar ataques de injeção de SQL
    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    
    try {
        // 3. Preparar a query usando o objeto PDO
        $stmt = $pdo->prepare($sql);
        
        // 4. Vincular os valores aos placeholders
        // 's' significa string. 'i' para int, 'd' para double, etc.
        $stmt->bindValue(1, $nome);
        $stmt->bindValue(2, $email);
        
        // 5. Executar a instrução
        $stmt->execute();
        
        echo "<p style='color:green;'>Usuário cadastrado com sucesso!</p>";
    } catch (PDOException $e) {
        // Se houver um erro, exibe a mensagem
        echo "<p style='color:red;'>Erro ao cadastrar: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h1>Cadastrar Novo Usuário</h1>
    
    <form action="index.php" method="POST">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>
        
        <label for="email">E-mail:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>