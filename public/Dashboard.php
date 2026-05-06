<?php
session_start();
require_once(__DIR__ . "/../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Dados do usuário
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

// Quizzes
$quizzes = $conn->query("SELECT * FROM quizzes");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Dashboard - StudyRank</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    color: white;
    padding: 20px;
    border-radius: 0 0 20px 20px;
}

/* CARD */
.card-custom {
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* QUIZ */
.quiz-card {
    border-radius: 15px;
    padding: 15px;
    background: white;
    margin-bottom: 15px;
    transition: 0.2s;
}

.quiz-card:hover {
    transform: scale(1.02);
}

/* BOTÃO */
.btn-start {
    background: #4e73df;
    color: white;
}

.progress {
    height: 10px;
}
</style>
</head>

<body>

<!-- HEADER -->

<div class="container mt-3">
    <div class="d-flex gap-2">
        <a href="dashboard.php" class="btn btn-outline-primary w-100">🏠 Dashboard</a>
        <a href="quizzes.php" class="btn btn-primary w-100">🧠 Quizzes</a>
        <a href="ranking.php" class="btn btn-warning w-100">🏆 Ranking</a>
    </div>
</div>
<div class="header">
    <h4>Olá, <?= $user['username'] ?> 👋</h4>
    <p>XP: <?= $user['xp'] ?> | Nível: <?= floor($user['xp']/100)+1 ?></p>
</div>

<div class="container mt-4">

    <!-- STATUS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-3">
                <h6>XP</h6>
                <h4><?= $user['xp'] ?></h4>
                <div class="progress">
                    <div class="progress-bar" style="width: <?= $user['xp'] % 100 ?>%"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3">
                <h6>Streak 🔥</h6>
                <h4><?= $user['streak'] ?> dias</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3">
                <h6>Nível</h6>
                <h4><?= floor($user['xp']/100)+1 ?></h4>
            </div>
        </div>
    </div>

    <!-- QUIZZES -->
    <h5 class="mb-3">Desafios</h5>

    <?php while ($quiz = $quizzes->fetch_assoc()): ?>
        <div class="quiz-card d-flex justify-content-between align-items-center">
            <div>
                <h6><?= $quiz['title'] ?></h6>
                <small class="text-muted"><?= $quiz['difficulty'] ?></small>
            </div>

            <a href="start_quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-start">
                Iniciar
            </a>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>