<?php
// ตั้งค่าการเชื่อมต่อ
$servername = "localhost";
$username = "root";
$password = ""; // ถ้ายังไม่ได้ตั้งรหัสผ่าน MySQL ให้เว้นว่างไว้
$dbname = "user_db";

// สร้างการเชื่อมต่อ
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
} else {
    echo "✅ Connected successfully to database '$dbname'";
}
?>
