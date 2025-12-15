<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $password2 = trim($_POST["password2"]);

    if (strlen($login) < 3) {
        exit("Login za krótki");
    }
    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        exit("Hasło musi mieć min. 8 znaków, wielką literę, cyfrę i znak specjalny");
     }
     
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Zły email");
    }

      if ($password !== $password2) {
        exit("Hasła nie są takie same");
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
    $stmt->execute([$login, $email]);

    if ($stmt->fetch()) {
        exit("Użytkownik już istnieje");
    }
    
    $stmt = $pdo->prepare("INSERT INTO users (login, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$login, $email, $hash]);

    echo "Rejestracja OK";
}
?>

<form method="POST">
    <input name="login" placeholder="Login" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Hasło" required>
    <input name="password2" type="password" placeholder="Powtórz hasło" required>
    <button>Rejestruj</button>
</form>
