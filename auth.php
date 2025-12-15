<?php
session_start();

function requireLogin() {
    if (empty($_SESSION["logged"])) {
        header("Location: login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();

    if ($_SESSION["role"] !== "admin") {
        http_response_code(403);
        exit("Brak uprawnień");
    }
}