<?php

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Access denied");
}

require_once __DIR__ . "/backend/db.php";

echo "Enter admin username: ";
$username = trim(fgets(STDIN));

echo "Enter admin password: ";
$password = rtrim(fgets(STDIN), "\r\n");

if ($username === "" || strlen($password) < 12) {
    exit("Use a valid username and a password of at least 12 characters.");
}

$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$stmt = $pdo->prepare(
    "INSERT INTO admins (username, password)
     VALUES (:username, :password)"
);

$stmt->execute([
    ":username" => $username,
    ":password" => $hashedPassword
]);

echo "Admin account created successfully.\n";
