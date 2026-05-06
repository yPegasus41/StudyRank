<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../data/quizzes.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Quizzes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.quiz-card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: 0.2s;
}

.quiz-card:hover {
    transform: scale(1.02);
}

.easy { border-left: 5px solid #1cc88a; }
.medium { border-left: 5px solid #f6c23e; }

.btn-start {
    background: #4e73df;
    color: white;
}
</style>
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4">🧠 Desafios</h3>

    <?php if (!empty($quizzes)): ?>
        <?php foreach ($quizzes as $quiz): ?>

            <div class="quiz-card <?= $quiz['difficulty'] ?>">

                <h5><?= $quiz['title'] ?></h5>
                <p><?= $quiz['description'] ?></p>

                <span class="badge bg-secondary">
                    <?= ucfirst($quiz['difficulty']) ?>
                </span>

                <span class="badge bg-success">
                    +<?= $quiz['xp'] ?> XP
                </span>

                <span class="badge bg-info">
                    <?= count($quiz['questions']) ?> perguntas
                </span>

                <br><br>

                <a href="quiz.php?id=<?= $quiz['id'] ?>" class="btn btn-start">
                    Iniciar
                </a>

            </div>

        <?php endforeach; ?>
    <?php else: ?>
        <p>Nenhum quiz encontrado</p>
    <?php endif; ?>

</div>

</body>
</html>