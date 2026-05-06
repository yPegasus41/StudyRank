<?php
session_start();
require_once(__DIR__ . "/../config/db.php");
require_once(__DIR__ . "/../data/quizzes.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? null;

// Buscar quiz
$quiz = null;
foreach ($quizzes as $q) {
    if ($q['id'] == $id) {
        $quiz = $q;
        break;
    }
}

if (!$quiz) {
    die("Quiz não encontrado");
}

// Calcular pontuação
$score = 0;
$total = count($quiz['questions']);

foreach ($quiz['questions'] as $index => $q) {
    if (isset($_POST["q$index"]) && $_POST["q$index"] == $q['correct']) {
        $score++;
    }
}

// XP (20 por acerto)
$xp = $score * 20;

// Atualizar no banco
$conn->query("UPDATE users SET xp = xp + $xp WHERE id = $user_id");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Resultado</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.result-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.xp {
    font-size: 28px;
    color: #1cc88a;
    font-weight: bold;
    animation: pop 0.5s ease;
}

@keyframes pop {
    0% { transform: scale(0.5); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
}
</style>
</head>

<body>

<div class="container mt-5">
    <div class="result-card">

        <h2>🎯 Resultado</h2>

        <p>Você acertou <strong><?= $score ?></strong> de <strong><?= $total ?></strong></p>

        <div class="xp">
            +<?= $xp ?> XP
        </div>

        <br>

        <a href="dashboard.php" class="btn btn-primary">Voltar ao Dashboard</a>
        <a href="quizzes.php" class="btn btn-secondary">Mais Quizzes</a>

    </div>
</div>

</body>
</html>