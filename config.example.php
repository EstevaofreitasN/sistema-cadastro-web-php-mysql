<?php
// Parte 2: conexão com o banco (PDO)
// Copie este arquivo para config.php e ajuste os dados LOCAIS.
// Nunca envie senha de verdade para o GitHub.
$host = "localhost";
$banco = "cadastro_estudo";
$usuario = "root";
$senha = ""; // sua senha local aqui, só no config.php

$pdo = new PDO(
    "mysql:host=$host;dbname=$banco;charset=utf8mb4",
    $usuario,
    $senha,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
