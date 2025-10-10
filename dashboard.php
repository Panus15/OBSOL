<?php
require_once "config.php";

// ตรวจสอบ session และ timeout
if (!isset($_SESSION['username']) || !check_session_timeout()) {
    // ถ้าหมดเวลา/ไม่ได้ล็อกอิน -> ไปหน้า index
    header("Location: index.php?msg=" . urlencode("กรุณาเข้าสู่ระบบอีกครั้ง (หมดเวลาเซสชัน)"));
    exit;
}

// ถ้ายัง active จะอัปเดต last_activity (check_session_timeout ทำให้มันอัปเดตแล้ว)
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>OBSOL | Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans bg-gray-50 text-gray-800">

  <!-- Header -->
 <header class="bg-white shadow-md fixed top-0 w-full z-50">
  <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
    <div class="flex items-center space-x-3">
      <img src="2.jpg" alt="โลโก้ OBSOL" class="w-12 h-12 rounded-full shadow-md border border-gray-200">
      <h1 class="text-2xl font-bold text-red-600">OBSOL</h1>
    </div>
    <nav>
      <ul class="flex space-x-8 text-lg font-medium items-center">
        <li><a href="#" id="navHome" class="hover:text-red-600 transition">หน้าหลัก</a></li>
        <li><a href="#" id="navUpload" class="hover:text-red-600 transition">อัปโหลด</a></li>
        <li><a href="logout.php" class="hover:text-red-600 transition">ออกจากระบบ</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- ใส่เนื้อหาเว็บไซต์หลักของคุณที่นี่ (ผมตัดมาเป็นตัวอย่างย่อ) -->
<main class="pt-24">
  <section class="bg-gradient-to-r from-red-200 via-white to-blue-200 py-20 text-center shadow-sm">
    <h2 class="text-5xl font-bold mb-4 text-red-700">AI วิเคราะห์เลือดอัจฉริยะ</h2>
    <p class="text-gray-700 max-w-2xl mx-auto mb-6 text-lg">
      ยินดีต้อนรับ, <?php echo htmlspecialchars($username); ?> — คุณเข้าสู่ระบบเรียบร้อยแล้ว
    </p>
  </section>
  <!-- ... ใส่โค้ดหน้าเว็บไซต์หลักทั้งหมดที่คุณเตรียมไว้ ... -->
</main>

</body>
</html>
