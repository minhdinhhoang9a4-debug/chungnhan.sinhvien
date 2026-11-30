<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tra cứu chứng nhận</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f5f6fa;
}

.header{
    background:#005baa;
    color:#fff;
    padding:20px;
}

.tilte{
    margin-left:50px;
}

.search-box{
    background:#fff;
    margin-top:30px;
    padding:25px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.08);
}

#loading{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(255,255,255,0.85);
    z-index:99999;
}

.spinner{
    position:absolute;
    top:50%;
    left:50%;
    width:60px;
    height:60px;
    margin-left:-30px;
    margin-top:-50px;
    border:6px solid #e0e0e0;
    border-top:6px solid #005baa;
    border-radius:50%;
    animation:spin 1s linear infinite;
}

.loading-text{
    position:absolute;
    top:calc(50% + 35px);
    width:100%;
    text-align:center;
    font-size:18px;
    color:#005baa;
    font-weight:600;
}

.logo{
    position:absolute;
    width:70px;
    height:70px;
    transform:scale(0.2);
}

@keyframes spin{
    0%{
        transform:rotate(0deg);
    }
    100%{
        transform:rotate(360deg);
    }
}

.footer{
  text-align:center;
  margin-top:25px;
  color:#94a3b8;
  font-size:13px;
}
</style>
</head>

<body>
    
<div class="header">
    <div class="container">
        <h4>TRA CỨU GIẤY CHỨNG NHẬN HOẠT ĐỘNG ĐOÀN THANH NIÊN - HỘI SINH VIÊN</h4>
        <h5>Trường Cao đẳng Cần Thơ</h5>
        <div style="text-align:right;">
            Lượt truy cập: <span id="visit-count">1</span>
        </div>
    </div>
</div>

<div class="container">
    <div class="search-box">
        <div class="row g-2">
            <div class="col-md-9">
                <input
                type="text"
                id="name"
                class="form-control form-control-lg"
                placeholder="Nhập họ tên">
            </div>
            <div class="col-md-3">
                <button
                class="btn btn-primary btn-lg w-100"
                onclick="timkiem()">
                Tra cứu
                </button>
            </div>
        </div>
    </div>

    <div id="ketqua" class="mt-4"></div>
</div>

<div id="loading">
    <div class="spinner"></div>
    <div class="loading-text">
        Đang tra cứu dữ liệu...
    </div>
</div>

<div class="footer">
    © 2026 Hệ thống tra cứu giấy chứng nhận hoạt động Đoàn Thanh niên - Hội Sinh viên Trường Cao đẳng Cần Thơ
</div>

<script>
// Bộ đếm tạm trên trình duyệt (thay thế counter.txt của PHP)
let count = parseInt(localStorage.getItem('visit_count') || '0') + 1;
localStorage.setItem('visit_count', count);
document.getElementById('visit-count').innerText = count.toLocaleString('vi-VN');

function timkiem(){
    let name = document.getElementById("name").value.trim();
    if(!name){
        alert("Vui lòng nhập họ tên cần tra cứu!");
        return;
    }

    document.getElementById("loading").style.display = "block";

    // LƯU Ý: Firebase Hosting không chạy được api.php. 
    // Bạn cần trỏ đường dẫn này về host PHP (cPanel) hoặc chuyển api.php sang dữ liệu JSON tĩnh.
    fetch("api.php?name=" + encodeURIComponent(name))
    .then(r => r.text())
    .then(html => {
        document.getElementById("ketqua").innerHTML = html;
        document.getElementById("loading").style.display = "none";
    })
    .catch(error => {
        document.getElementById("loading").style.display = "none";
        alert("Có lỗi khi tra cứu dữ liệu");
        console.log(error);
    });
}

document.getElementById("name").addEventListener("keypress", function(e){
    if(e.key === "Enter"){
        timkiem();
    }
});
</script>

</body>
</html>
