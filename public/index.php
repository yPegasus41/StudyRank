<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once(__DIR__ . "/../config/db.php");

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email ou senha inválidos";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>StudyRank - Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #4e73df, #1cc88a);
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.login-card {
    width: 350px;
    border-radius: 15px;
    padding: 30px;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.logo {
    text-align: center;
    font-size: 28px;
    font-weight: bold;
    color: #4e73df;
}

.btn-custom {
    background: #4e73df;
    color: white;
}

.btn-custom:hover {
    background: #2e59d9;
}
</style>
</head>

<body>

<div class="login-card">
    
    <div class="logo mb-3">📊 StudyRank</div>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" class="form-control" placeholder="Senha" required>
        </div>

        <button class="btn btn-custom w-100">Entrar</button>
    </form>

    <div class="text-center mt-3">
        <small>Não tem conta? <a href="register.php">Criar conta</a></small>
    </div>

</div>

</body>
</html>