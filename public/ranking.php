<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . "/../config/db.php");

$result = $conn->query("
    SELECT username, xp 
    FROM users 
    ORDER BY xp DESC 
    LIMIT 10
");

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ranking</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f4f6f9;
}

/* PODIO */
.podium {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    margin-bottom: 40px;
}

.podium-item {
    width: 120px;
    text-align: center;
    margin: 0 10px;
    color: white;
    border-radius: 10px 10px 0 0;
    padding-top: 10px;
}

.first {
    height: 180px;
    background: gold;
}

.second {
    height: 140px;
    background: silver;
}

.third {
    height: 120px;
    background: #cd7f32;
}

.name {
    font-weight: bold;
}

.xp {
    font-size: 14px;
}

/* LISTA */
.rank-card {
    background: white;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 10px;
    display: flex;
    justify-content: space-between;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
</style>
</head>

<body>

<div class="container mt-4">

    <h3 class="mb-4 text-center">🏆 Ranking</h3>

    <!-- PODIO -->
    <div class="podium">

        <?php if(isset($users[1])): ?>
        <div class="podium-item second">
            🥈
            <div class="name"><?= $users[1]['username'] ?></div>
            <div class="xp"><?= $users[1]['xp'] ?> XP</div>
        </div>
        <?php endif; ?>

        <?php if(isset($users[0])): ?>
        <div class="podium-item first">
            🥇
            <div class="name"><?= $users[0]['username'] ?></div>
            <div class="xp"><?= $users[0]['xp'] ?> XP</div>
        </div>
        <?php endif; ?>

        <?php if(isset($users[2])): ?>
        <div class="podium-item third">
            🥉
            <div class="name"><?= $users[2]['username'] ?></div>
            <div class="xp"><?= $users[2]['xp'] ?> XP</div>
        </div>
        <?php endif; ?>

    </div>

    <!-- LISTA 4 ao 10 -->
    <?php for ($i = 3; $i < count($users); $i++): ?>
        <div class="rank-card">
            <div>#<?= $i + 1 ?></div>
            <div><?= $users[$i]['username'] ?></div>
            <div><?= $users[$i]['xp'] ?> XP</div>
        </div>
    <?php endfor; ?>

</div>

</body>
</html>