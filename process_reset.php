<?php
include_once(__DIR__ . '/Backend/database/config.php');

$token = $_POST["token"]; 
$email = $_POST["email"];
$new_password = $_POST["new_password"];
$confirm_password = $_POST["confirm_password"];

if ($new_password !== $confirm_password) {
    die("Passwords do not match.");
}

$token_hash = hash("sha256", $token); // Hash the raw token for verification

$connexion = new Connexion();
$pdo = $connexion->pdo;

$sql = "SELECT * FROM employés WHERE token = ? AND email = ? AND token_expirey > NOW()";
$stmt = $pdo->prepare($sql);
$stmt->execute([$token_hash, $email]);

$user = $stmt->fetch();

if (!$user) {
    die("Invalid or expired token.");
}

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$sql = "UPDATE employés SET mot_de_passe = ?, token = NULL, token_expirey = NULL WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$hashed_password, $email]);

if ($stmt->rowCount() > 0) {
    header('location:index.php');
} else {
    header('location:reset_password.php');
}
?>
