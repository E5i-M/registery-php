<?php
session_start();
require "db.php";

if (empty($_SESSION["logged"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];

/* =========================
   POBRANIE DANYCH
========================= */
$stmt = $pdo->prepare("
    SELECT login, email, first_name, last_name, phone 
    FROM users 
    WHERE id = ?
");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    exit("Użytkownik nie istnieje");
}

/* =========================
   ZAPIS EDYCJI
========================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email     = trim($_POST["email"]);
    $firstName = trim($_POST["first_name"]);
    $lastName  = trim($_POST["last_name"]);
    $phone     = trim($_POST["phone"]);
    $password  = trim($_POST["password"]);

    // Walidacja
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Niepoprawny email");
    }

    if (strlen($firstName) < 2 || strlen($lastName) < 2) {
        exit("Imię lub nazwisko za krótkie");
    }

    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) {
        exit("Niepoprawny numer telefonu");
    }

    // Sprawdzenie emaila (czy nie zajęty)
    $stmt = $pdo->prepare("
        SELECT id FROM users WHERE email = ? AND id != ?
    ");
    $stmt->execute([$email, $userId]);

    if ($stmt->fetch()) {
        exit("Email jest już zajęty");
    }

    /* =========================
       ZMIANA HASŁA (OPCJONALNA)
    ========================= */
    if (!empty($password)) {

        if (
            strlen($password) < 8 ||
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[a-z]/", $password) ||
            !preg_match("/[0-9]/", $password) ||
            !preg_match("/[\W]/", $password)
        ) {
            exit("Nowe hasło za słabe");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            UPDATE users 
            SET email=?, first_name=?, last_name=?, phone=?, password=?
            WHERE id=?
        ");
        $stmt->execute([
            $email, $firstName, $lastName, $phone, $hash, $userId
        ]);

    } else {
        // Bez zmiany hasła
        $stmt = $pdo->prepare("
            UPDATE users 
            SET email=?, first_name=?, last_name=?, phone=?
            WHERE id=?
        ");
        $stmt->execute([
            $email, $firstName, $lastName, $phone, $userId
        ]);
    }

    echo "Profil zaktualizowany";
}
?>
<h2>Edycja profilu</h2>

<form method="POST">
    <label>Login (niezmienny)</label><br>
    <input value="<?= htmlspecialchars($user['login']) ?>" disabled><br><br>

    <label>Email</label><br>
    <input name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Imię</label><br>
    <input name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required><br><br>

    <label>Nazwisko</label><br>
    <input name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required><br><br>

    <label>Telefon</label><br>
    <input name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required><br><br>

    <label>Nowe hasło (opcjonalnie)</label><br>
    <input name="password" type="password"><br><br>

    <button>Zapisz zmiany</button>
</form>
