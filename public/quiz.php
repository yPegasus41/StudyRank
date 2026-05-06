<?php
session_start();
require_once(__DIR__ . "/../data/quizzes.php");

$id = $_GET['id'] ?? null;

$quiz = null;

// procurar o quiz pelo ID
foreach ($quizzes as $q) {
    if ($q['id'] == $id) {
        $quiz = $q;
        break;
    }
}

// se não encontrar
if (!$quiz) {
    die("Quiz não encontrado");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title><?= $quiz['title'] ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

.card-question {
    background: white;
    padding: 20px;
    border-radius: 15px;
    margin-bottom: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.option {
    padding: 10px;
    border-radius: 10px;
    cursor: pointer;
    margin-bottom: 8px;
    border: 1px solid #ddd;
}

.option:hover {
    background: #f1f1f1;
}
</style>
</head>

<body>

<div class="container mt-4">

    <h3><?= $quiz['title'] ?></h3>
    <p><?= $quiz['description'] ?></p>

    <form method="POST" action="result.php?id=<?= $quiz['id'] ?>">

        <?php foreach ($quiz['questions'] as $index => $q): ?>
            <div class="card-question">
                <p><strong><?= $q['question'] ?></strong></p>

                <?php foreach ($q['options'] as $i => $opt): ?>
                    <label class="option">
                        <input type="radio" name="q<?= $index ?>" value="<?= $i ?>" required>
                        <?= $opt ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button class="btn btn-success w-100">Finalizar Quiz</button>

    </form>

</div>

</body>
</html>
