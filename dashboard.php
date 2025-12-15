<?php
require "auth.php";
requireLogin();
?>

<h1>Panel użytkownika</h1>

<?php
echo $_SESSION["logged"];
echo $_SESSION["role"];
?>

<?php if ($_SESSION["role"] === "admin"): ?>
    <p><strong>Jesteś ADMINEM</strong></p>
    <a href="admin.php">Panel admina</a>
    
<?php elseif ($_SESSION["role"] === "mod"): ?>
    <p><strong>Jesteś MODERATOREM</strong></p>
    <a href="mode.php">Panel Moderatora</a>
<?php else: ?>
       
    <p>Zwykły użytkownik</p>

<?php endif; ?>



<a href="logout.php">Wyloguj</a>