<?php
// Definir as credenciais de conexão
$host = 'localhost';
$dbname = 'aula_php';
$username = 'root'; // Seu nome de usuário do MySQL
$password = ''; // Sua senha do MySQL (em XAMPP/WAMP geralmente é vazia)

try {
    // Criar uma nova instância do PDO para se conectar ao banco de dados
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Definir o modo de erro do PDO para lançar exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Echo para fins de teste, para saber se a conexão foi bem-sucedida
    // echo "Conexão bem-sucedida!";
} catch (PDOException $e) {
    // Se a conexão falhar, exibe a mensagem de erro e interrompe o script
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>