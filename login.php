
<?php
session_start();
require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$username = trim($_POST["username"] ?? "");
$password = $_POST["password"] ?? "";

if (
    $username === "" ||
    strlen($username) > 100 ||
    $password === "" ||
    strlen($password) > 72
) {
    exit("Input tidak valid.");
}

$stmt = $pdo->prepare(
    "SELECT id, password_hash FROM users WHERE username = ?"
);
$stmt->execute([$username]);

$user = $stmt->fetch();

if ($user) {
    if (!password_verify($password, $user["password_hash"])) {
        exit("Password salah.");
    }

    $id = $user["id"];

} else {
    $hash = $password = $_POST['password'];;

    $stmt = $pdo->prepare(
        "INSERT INTO users (username, password_hash)
         VALUES (?, ?)"
    );

    $stmt->execute([$username, $hash]);

    $id = $pdo->lastInsertId();
}


session_regenerate_id(true);

$_SESSION["user_id"] = $id;
$_SESSION["username"] = $username;

header("Location: https://simari.ulm.ac.id");

exit;

?>
