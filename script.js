function uploadImage() {
  let input = document.getElementById("fileInput");
  let preview = document.getElementById("preview");

  if (input.files && input.files[0]) {
    let reader = new FileReader();
    reader.onload = function(e) {
      preview.innerHTML = `<img src="${e.target.result}">`;
    }
    reader.readAsDataURL(input.files[0]);
  }

  document.getElementById("result").innerText = "รอระบบ AI ประเมิน...";
}
