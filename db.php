<?php

$db_host = 'localhost';
$db_name = 'db_lista_tarefa';
$db_user = 'root';
$db_pass = '';
$db_charset = 'utf8mb4';

try {
    $pdo_init = new PDO("mysql:host=$db_host;charset=$db_charset", $db_user, $db_pass);
    $pdo_init->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET $db_charset COLLATE utf8mb4_unicode_ci;");
} catch (PDOException $e) {
    die("Erro ao conectar ao MySQL ou criar o banco de dados: " . $e->getMessage());
}

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=$db_charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
    $tabela_tarefas_sql = "
    CREATE TABLE IF NOT EXISTS tarefas (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        status ENUM('pendente', 'concluida') NOT NULL DEFAULT 'pendente',
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;
    ";
    $pdo->exec($tabela_tarefas_sql);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}
?>