<?php

session_start();
include "db.php";

// ── 1. Collect form data ──────────────────────────────────────────
$username = trim($_POST['username']);
$password = $_POST['password'];

// ── 2. Basic check ────────────────────────────────────────────────
if (empty($username) || empty($password)) {
    die("Please enter username and password.");
}

// ── 3. Find user using prepared statement (NO SQL injection risk) ──
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

// ── 4. Check if user exists ───────────────────────────────────────
if ($stmt->num_rows === 0) {

    echo '<script>
        alert("User not found. Please signup first.");
        window.location.href = "index.php";
    </script>';
    exit();
}

// ── 5. Fetch the row ──────────────────────────────────────────────
$stmt->bind_result($id, $db_username, $db_password);
$stmt->fetch();

// ── 6. Verify password ────────────────────────────────────────────
if (password_verify($password, $db_password)) {

    // ✅ Password correct — save user info in session
    $_SESSION['user_id']  = $id;           // ← NEW: needed for DB queries later
    $_SESSION['username'] = $db_username;

    // Go to inbox/dashboard
    header("Location: content.php");
    exit();

} else {

    // ❌ Wrong password
    echo '<script>
        alert("Incorrect password. Please try again.");
        window.location.href = "index.php";
    </script>';
    exit();

}

$stmt->close();
$conn->close();

?>