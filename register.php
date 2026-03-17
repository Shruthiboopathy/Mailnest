<?php

session_start();
include "db.php";

// ── 1. Collect form data ──────────────────────────────────────────
$username = trim($_POST['username']);
$email    = trim($_POST['email']);       // ← was missing before
$password = $_POST['password'];
$mobile   = trim($_POST['mobile'] ?? '');

// ── 2. Basic server-side checks ───────────────────────────────────
if (empty($username) || empty($email) || empty($password)) {
    die("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email address.");
}

// ── 3. Check if username OR email already exists ──────────────────
$check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$check->bind_param("ss", $username, $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    // Go back to signup with an error message
    echo '<script>
        alert("Username or Email already taken. Please choose another.");
        window.location.href = "signup.php";
    </script>';
    exit();
}
$check->close();

// ── 4. Hash the password ──────────────────────────────────────────
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// ── 5. Insert using a prepared statement (safe from SQL injection) ─
$stmt = $conn->prepare(
    "INSERT INTO users (username, email, password, mobile) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $username, $email, $hashed_password, $mobile);

if ($stmt->execute()) {

    // Signup success → go to login page
    echo '<script>
        alert("Signup successful! Please login.");
        window.location.href = "index.php";
    </script>';
    exit();

} else {

    echo "Something went wrong: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>