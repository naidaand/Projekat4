<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ime = htmlspecialchars($_POST['ime']);
    $prezime = htmlspecialchars($_POST['prezime']);
    $email = htmlspecialchars($_POST['email']);

    if (!empty($ime) && !empty($prezime) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $stmt = $conn->prepare("INSERT INTO users (ime, prezime, email) VALUES (?, ?, ?)");
        $stmt->execute([$ime, $prezime, $email]);

        header("Location: index.php");
    } else {
        echo "Neispravni podaci!";
    }
}
?>