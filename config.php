<?php
$host = 'localhost';
$db   = 'arthut';
$user = 'root';
$pass = ''; // Padrão do XAMPP é vazio

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    print("Conexão com DB - $db - realiada com sucesso.");
} catch (PDOException $e) {
    die("Erro na conexão com o DB $db" . $e->getMessage());
}
?>