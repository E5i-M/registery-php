<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login      = trim($_POST["login"]);
    $email      = trim($_POST["email"]);
    $firstName  = trim($_POST["first_name"]);
    $lastName   = trim($_POST["last_name"]);
    $phone      = trim($_POST["phone"]);
    $password   = trim($_POST["password"]);
    $password2  = trim($_POST["password2"]);

    // Login
    if (strlen($login) < 3) {
        exit("Login za krótki");
    }

    // Imię i nazwisko
    if (strlen($firstName) < 2 || strlen($lastName) < 2) {
        exit("Imię i nazwisko za krótkie");
    }

    // Telefon (prosta walidacja)
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) {
        exit("Niepoprawny numer telefonu");
    }

    // Email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Zły email");
    }

    // Hasło
    if (
        strlen($password) < 8 ||
        !preg_match("/[A-Z]/", $password) ||
        !preg_match("/[a-z]/", $password) ||
        !preg_match("/[0-9]/", $password) ||
        !preg_match("/[\W]/", $password)
    ) {
        exit("Hasło musi mieć min. 8 znaków, wielką literę, cyfrę i znak specjalny");
    }

    if ($password !== $password2) {
        exit("Hasła nie są takie same");
    }

    // Hash
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Sprawdzenie duplikatu
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE login = ? OR email = ?"
    );
    $stmt->execute([$login, $email]);

    if ($stmt->fetch()) {
        exit("Użytkownik już istnieje");
    }

    // INSERT
    $stmt = $pdo->prepare(
        "INSERT INTO users 
        (login, email, first_name, last_name, phone, password) 
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $login,
        $email,
        $firstName,
        $lastName,
        $phone,
        $hash
    ]);

    echo "Rejestracja OK";
}
?>

<form method="POST">
    <input name="login" placeholder="Login" required>
    <input name="email" type="email" placeholder="Email" required>

    <input name="first_name" placeholder="Imię" required>
    <input name="last_name" placeholder="Nazwisko" required>
    <input name="phone" placeholder="Numer telefonu" required>

    <input name="password" type="password" placeholder="Hasło" required>
    <input name="password2" type="password" placeholder="Powtórz hasło" required>

    <button>Rejestruj</button>
</form>
