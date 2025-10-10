<?php
// login.php
require_once "config.php";

$identifier = trim($_POST['identifier'] ?? '');
$password = $_POST['password'] ?? '';

if (!$identifier || !$password) {
    header("Location: index.php?msg=" . urlencode("กรุณากรอกข้อมูลให้ครบ"));
    exit;
}

// ดึง user
$stmt = mysqli_prepare($conn, "SELECT id, password_hash FROM users WHERE identifier = ?");
mysqli_stmt_bind_param($stmt, "s", $identifier);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $id, $password_hash);
if (mysqli_stmt_fetch($stmt)) {
    // พบผู้ใช้ -> ตรวจสอบรหัสผ่าน
    mysqli_stmt_close($stmt);
    if (password_verify($password, $password_hash)) {
        // สร้าง session
        session_regenerate_id(true);
        $_SESSION['username'] = $identifier;
        $_SESSION['user_id'] = $id;
        $_SESSION['last_activity'] = time();
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: index.php?msg=" . urlencode("อีเมลหรือรหัสผ่านไม่ถูกต้อง"));
        exit;
    }
} else {
    mysqli_stmt_close($stmt);
    header("Location: index.php?msg=" . urlencode("อีเมลหรือรหัสผ่านไม่ถูกต้อง"));
    exit;
}
?>
