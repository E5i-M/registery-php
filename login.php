<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);

    $stmt = $pdo->prepare("SELECT id, password, role FROM users WHERE login = ?");
    $stmt->execute([$login]); // Wykonanie zapytania
    $user = $stmt->fetch(); // Pobranie użytkownika z bazy danych

    if (!$user || !password_verify($password, $user["password"])) {
        exit("Błędne dane logowania");
    }



    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["role"]    = $user["role"]; 
    $_SESSION["logged"] = true;

    header("Location: dashboard.php");
    exit;
}
?>
<form method="POST">
    <input name="login" placeholder="Login" required>
    <input name="password" type="password" placeholder="Hasło" required>
    <button>Zaloguj</button>
</form>