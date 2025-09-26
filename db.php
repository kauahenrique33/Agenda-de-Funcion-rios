<?php
// Arquivo: db.php

$host = 'localhost';
$usuario = 'root'; // ALTERE SE NECESSÁRIO
$senha = '';       // ALTERE SE NECESSÁRIO
$banco = 'agenda'; // O nome do seu banco de dados
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$banco;charset=$charset";
$opcoes = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $conexao = new PDO($dsn, $usuario, $senha, $opcoes);
} catch (\PDOException $e) {
    die("ERRO DE CONEXÃO COM O BANCO DE DADOS: " . $e->getMessage()); 
}
?>