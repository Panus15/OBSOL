<?php
// register.php
require_once "config.php";

// รับข้อมูล POST แบบปลอดภัย
$identifier = trim($_POST['identifier'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';

// ฟังก์ชันตรวจสอบว่าเป็นอีเมลหรือเบอร์โทร
function is_email($s) {
    return filter_var($s, FILTER_VALIDATE_EMAIL) !== false;
}
function is_phone($s) {
    // ตรวจสอบให้เป็นตัวเลข 7-15 หลัก (ปรับได้ตามต้องการ)
    return preg_match('/^[0-9]{7,15}$/', $s);
}

if (!$identifier || !$password || !$confirm) {
    header("Location: index.php?msg=" . urlencode("กรุณากรอกข้อมูลให้ครบ"));
    exit;
}
if ($password !== $confirm) {
    header("Location: index.php?msg=" . urlencode("รหัสผ่านไม่ตรงกัน"));
    exit;
}
if (strlen($password) < 6) {
    header("Location: index.php?msg=" . urlencode("รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร"));
    exit;
}
if (!is_email($identifier) && !is_phone($identifier)) {
    header("Location: index.php?msg=" . urlencode("กรุณากรอกอีเมลหรือเบอร์โทรศัพท์ที่ถูกต้อง"));
    exit;
}

// ตรวจสอบไม่ให้ซ้ำ
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE identifier = ?");
mysqli_stmt_bind_param($stmt, "s", $identifier);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?msg=" . urlencode("บัญชีนี้มีอยู่แล้ว"));
    exit;
}
mysqli_stmt_close($stmt);

// แฮชรหัสผ่าน
$hash = password_hash($password, PASSWORD_DEFAULT);

// เพิ่มผู้ใช้ใหม่
$stmt = mysqli_prepare($conn, "INSERT INTO users (identifier, password_hash) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $identifier, $hash);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if ($ok) {
    header("Location: index.php?msg=" . urlencode("สมัครสมาชิกสำเร็จ โปรดล็อกอิน"));
    exit;
} else {
    header("Location: index.php?msg=" . urlencode("เกิดข้อผิดพลาด ลองอีกครั้ง"));
    exit;
}
?>
