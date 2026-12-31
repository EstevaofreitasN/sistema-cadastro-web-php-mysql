<?php
// Parte 4: receber o formulário e salvar no MySQL com segurança
require __DIR__ . "/config.php"; // criado a partir de config.example.php

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
    exit("Dados inválidos. Volte e confira o formulário.");
}

// Nunca salvar a senha pura: salvar só o hash
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Prepared statement: separa o SQL dos dados (protege contra SQL injection)
$sql = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (:nome, :email, :hash)";
$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([":nome" => $nome, ":email" => $email, ":hash" => $hash]);
    echo "Cadastro salvo com sucesso, " . htmlspecialchars($nome) . "!";
} catch (PDOException $e) {
    echo "Não foi possível cadastrar. O e-mail já pode existir.";
}
