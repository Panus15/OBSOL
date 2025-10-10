<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>OBSOL | ระบบปัญญาประดิษฐ์วิเคราะห์เลือด</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .loading-img {
      background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
      background-size: 200% 100%;
      animation: loading 1.5s infinite;
    }
    
    @keyframes loading {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }
  </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">

  <!-- Header -->
  <header class="bg-white shadow-md fixed top-0 w-full z-50">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
      <div class="flex items-center space-x-3">
        <!-- ใช้ SVG แทนรูปภาพ -->
        <div class="w-12 h-12 rounded-full shadow-md border border-gray-200 bg-red-600 flex items-center justify-center">
          <span class="text-white font-bold text-lg">OB</span>
        </div>
        <h1 class="text-2xl font-bold text-red-600">OBSOL</h1>
      </div>
      <nav>
        <ul class="flex space-x-8 text-lg font-medium">
          <li><a href="#" id="navHome" class="hover:text-red-600 transition">หน้าหลัก</a></li>
          <li><a href="#" id="navUpload" class="hover:text-red-600 transition">อัปโหลด</a></li>
          <li><a href="#" class="hover:text-red-600 transition">ติดต่อ</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Home Page -->
  <main id="homePage" class="pt-24">

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-red-200 via-white to-blue-200 py-20 text-center shadow-sm">
      <h2 class="text-5xl font-bold mb-4 text-red-700">AI วิเคราะห์เลือดอัจฉริยะ</h2>
      <p class="text-gray-700 max-w-2xl mx-auto mb-6 text-lg">
        ระบบปัญญาประดิษฐ์เพื่อช่วยแพทย์ในการตรวจค่าสมบูรณ์ของเลือด (CBC)
        โดยใช้โมเดล <strong>YOLOv11</strong> เพื่อจำแนกและนับจำนวนเซลล์ในเลือดอย่างแม่นยำ
      </p>
    </section>

    <!-- Section: เกี่ยวกับโครงงาน -->
    <section class="max-w-6xl mx-auto my-16 px-6">
      <div class="grid md:grid-cols-2 gap-10 items-center">
        <!-- ใช้ placeholder รูปภาพจากบริการออนไลน์ -->
        <div class="loading-img rounded-xl shadow-lg w-full h-64 flex items-center justify-center">
          <span class="text-gray-500">กำลังโหลดภาพ...</span>
        </div>
        <div>
          <h3 class="text-3xl font-bold text-red-600 mb-4">ระบบปัญญาประดิษฐ์สำหรับการจำแนกและนับจำนวนเซลล์เม็ดเลือด</h3>
          <p class="text-gray-700 leading-relaxed mb-4">
            โดยใช้เทคนิค Deep Learning ผ่านโมเดล YOLOv11 ซึ่งมีความสามารถในการตรวจจับวัตถุในภาพได้อย่างรวดเร็วและแม่นยำ
          </p>
          <p class="text-gray-700 leading-relaxed">
            ระบบสามารถระบุชนิดของเม็ดเลือด เช่น RBC, WBC, และ Platelet
            เพื่อนำข้อมูลไปประเมินความผิดปกติทางโลหิตวิทยาเบื้องต้นได้ เช่น ภาวะโลหิตจาง ภาวะเกล็ดเลือดต่ำ
            หรือโรคมะเร็งเม็ดเลือดขาว
          </p>
        </div>
      </div>
    </section>

    <!-- Section: การทำงานของระบบ AI -->
    <section class="bg-gradient-to-r from-blue-50 to-red-50 py-16">
      <div class="max-w-6xl mx-auto px-6 text-center">
        <h3 class="text-3xl font-bold text-red-600 mb-8">หลักการทำงานของระบบ AI</h3>

        <div class="grid md:grid-cols-4 gap-8">
          <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <!-- ใช้ไอคอนจาก Font Awesome CDN -->
            <div class="mx-auto mb-3 w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
              <span class="text-blue-600 text-2xl">📤</span>
            </div>
            <h4 class="font-semibold text-lg mb-2">1. รับภาพตัวอย่าง</h4>
            <p class="text-gray-600 text-sm">ผู้ใช้ทำการอัปโหลดภาพสเมียร์เลือดจากกล้องจุลทรรศน์เข้าสู่ระบบ</p>
          </div>
          <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="mx-auto mb-3 w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center">
              <span class="text-purple-600 text-2xl">🔍</span>
            </div>
            <h4 class="font-semibold text-lg mb-2">2. จำแนกชนิดเซลล์</h4>
            <p class="text-gray-600 text-sm">โมเดล YOLOv11 ประมวลผลภาพและจำแนกเซลล์เม็ดเลือดเป็นแต่ละชนิด</p>
          </div>
          <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="mx-auto mb-3 w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center">
              <span class="text-yellow-600 text-2xl">🔢</span>
            </div>
            <h4 class="font-semibold text-lg mb-2">3. นับจำนวนเซลล์</h4>
            <p class="text-gray-600 text-sm">ระบบคำนวณจำนวนเซลล์แต่ละชนิดอัตโนมัติจากกรอบตรวจจับในภาพ</p>
          </div>
          <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
            <div class="mx-auto mb-3 w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
              <span class="text-red-600 text-2xl">📊</span>
            </div>
            <h4 class="font-semibold text-lg mb-2">4. วิเคราะห์ผลเบื้องต้น</h4>
            <p class="text-gray-600 text-sm">เปรียบเทียบค่าที่ได้กับค่ามาตรฐาน CBC เพื่อประเมินความเสี่ยงโรคทางโลหิตวิทยา</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Section: ผลลัพธ์และประโยชน์ -->
    <section class="max-w-6xl mx-auto my-16 px-6 text-center">
      <h3 class="text-3xl font-bold text-red-600 mb-6">ผลลัพธ์และประโยชน์ของระบบ</h3>
      <p class="text-gray-700 max-w-3xl mx-auto mb-8">
        ระบบ BloodAI สามารถจำแนกและนับจำนวนเซลล์เม็ดเลือดได้อย่างแม่นยำในระดับ 95%
        และช่วยลดภาระงานของบุคลากรทางการแพทย์ได้อย่างมีนัยสำคัญ
        โดยเฉพาะในพื้นที่ที่ขาดแคลนเครื่องมือและผู้เชี่ยวชาญด้านโลหิตวิทยา
      </p>
      
      <!-- ใช้รูปภาพจากบริการออนไลน์ที่มีอยู่จริง -->
      <div class="loading-img rounded-xl shadow-lg w-full h-64 mx-auto max-w-2xl flex items-center justify-center">
        <span class="text-gray-500">ภาพตัวอย่างผลการวิเคราะห์</span>
      </div>
      
      <div class="mt-10">
        <button id="startBtn2" class="bg-red-600 text-white px-8 py-3 rounded-lg shadow-md hover:bg-red-700 text-lg transition-all">
          เริ่มใช้งาน
        </button>
      </div>
    </section>
  </main>

  <!-- Upload Page -->
  <section id="uploadPage" class="hidden pt-24">
    <div class="bg-gradient-to-r from-red-100 to-blue-100 py-20 text-center">
      <h2 class="text-4xl font-bold mb-4 text-red-700">อัปโหลดภาพเพสเลือดเพื่อวิเคราะห์</h2>
      <p class="text-gray-700 mb-6">เลือกรูปภาพสเมียร์เลือด ระบบจะใช้โมเดล YOLOv11 วิเคราะห์และแสดงผลเบื้องต้น</p>
    </div>

    <div class="max-w-4xl mx-auto my-10 p-6 bg-white rounded-xl shadow-md text-center">
      <h3 class="text-2xl font-semibold mb-4 text-red-600">อัปโหลดภาพเพสเลือด</h3>
      
      <!-- ปรับปรุงส่วนอัปโหลด -->
      <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 mb-4 hover:border-red-400 transition-colors">
        <input type="file" id="fileInput" accept="image/*" class="hidden">
        <label for="fileInput" class="cursor-pointer block">
          <div class="text-4xl mb-2">📁</div>
          <p class="text-gray-600 mb-2">คลิกเพื่อเลือกไฟล์หรือลากไฟล์มาวางที่นี่</p>
          <p class="text-sm text-gray-500">รองรับไฟล์ JPG, PNG ขนาดไม่เกิน 5MB</p>
        </label>
      </div>
      
      <div id="preview" class="mt-4 min-h-40 flex items-center justify-center">
        <p class="text-gray-500">ภาพที่อัปโหลดจะแสดงที่นี่</p>
      </div>
      
      <button id="analyzeBtn" class="bg-red-600 text-white px-6 py-2 rounded-lg mt-4 hover:bg-red-700 transition hidden">
        เริ่มวิเคราะห์
      </button>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gradient-to-r from-red-600 to-blue-600 text-white py-6 text-center">
    <p>© 2025 BloodAI | พัฒนาโดย OBSOL | เพื่อการศึกษาและสาธารณสุข</p>
  </footer>

  <script>
    const homePage = document.getElementById('homePage');
    const uploadPage = document.getElementById('uploadPage');
    const navHome = document.getElementById('navHome');
    const navUpload = document.getElementById('navUpload');
    const startBtn2 = document.getElementById('startBtn2');
    const fileInput = document.getElementById('fileInput');
    const preview = document.getElementById('preview');
    const analyzeBtn = document.getElementById('analyzeBtn');

    function showUpload() {
      homePage.classList.add('hidden');
      uploadPage.classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    [startBtn2, navUpload].forEach(btn => {
      if (btn) btn.addEventListener('click', showUpload);
    });

    navHome.addEventListener('click', () => {
      uploadPage.classList.add('hidden');
      homePage.classList.remove('hidden');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    if (fileInput) {
      fileInput.addEventListener('change', () => {
        const file = fileInput.files[0];
        if (file) {
          // ตรวจสอบขนาดไฟล์
          if (file.size > 5 * 1024 * 1024) {
            alert('ไฟล์มีขนาดใหญ่เกินไป กรุณาเลือกไฟล์ขนาดไม่เกิน 5MB');
            return;
          }
          
          const reader = new FileReader();
          reader.onload = e => {
            preview.innerHTML = `
              <div class="text-center">
                <img src="${e.target.result}" class="mx-auto max-h-80 rounded-lg shadow mb-2"/>
                <p class="text-sm text-gray-600">${file.name}</p>
              </div>
            `;
            analyzeBtn.classList.remove('hidden');
          };
          reader.readAsDataURL(file);
        }
      });
      
      // เพิ่มฟังก์ชันลากและวาง
      const dropArea = fileInput.parentElement;
      ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, preventDefaults, false);
      });
      
      function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
      }
      
      ['dragenter', 'dragover'].forEach(eventName => {
        dropArea.addEventListener(eventName, () => {
          dropArea.classList.add('border-red-400', 'bg-red-50');
        }, false);
      });
      
      ['dragleave', 'drop'].forEach(eventName => {
        dropArea.addEventListener(eventName, () => {
          dropArea.classList.remove('border-red-400', 'bg-red-50');
        }, false);
      });
      
      dropArea.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        const files = dt.files;
        fileInput.files = files;
        fileInput.dispatchEvent(new Event('change'));
      }, false);
    }
    
    // เพิ่มการจำลองการวิเคราะห์
    if (analyzeBtn) {
      analyzeBtn.addEventListener('click', () => {
        analyzeBtn.disabled = true;
        analyzeBtn.textContent = 'กำลังวิเคราะห์...';
        
        // จำลองการประมวลผล
        setTimeout(() => {
          preview.innerHTML += `
            <div class="mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
              <h4 class="font-bold text-green-700 mb-2">ผลการวิเคราะห์เสร็จสิ้น</h4>
              <div class="text-left text-sm">
                <p>• เม็ดเลือดแดง (RBC): 4.5 ล้านเซลล์/ไมโครลิตร</p>
                <p>• เม็ดเลือดขาว (WBC): 7,200 เซลล์/ไมโครลิตร</p>
                <p>• เกล็ดเลือด: 250,000 เซลล์/ไมโครลิตร</p>
                <p class="mt-2 font-medium">ผล: ปกติ</p>
              </div>
            </div>
          `;
          analyzeBtn.classList.add('hidden');
        }, 2000);
      });
    }
  </script>

</body>
</html>