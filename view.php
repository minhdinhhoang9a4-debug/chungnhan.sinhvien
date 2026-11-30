<?php

// Kiểm tra dữ liệu truyền sang

if(!isset($_GET['data'])){

    die('Không có dữ liệu chứng nhận');

}

$row = json_decode(
    base64_decode($_GET['data']),
    true
);

$file = 'counter.json';

$counter = [];

if(file_exists($file)){
    $counter = json_decode(
        file_get_contents($file),
        true
    );
}

$key =
$row['hoten'].'|'.
$row['hoatdong'];

if(!isset($counter[$key])){
    $counter[$key] = 0;
}

$counter[$key]++;

file_put_contents(
    $file,
    json_encode(
        $counter,
        JSON_UNESCAPED_UNICODE |
        JSON_PRETTY_PRINT
    )
);

$luotxem = $counter[$key];


if(!$row){

    die('Dữ liệu không hợp lệ');

}

// Đường dẫn ảnh chứng nhận

$template =
    'assets/' .
    trim($row['maloai']) .
    '.png';

// Kiểm tra file tồn tại

if(!file_exists($template)){

    die(
        'Không tìm thấy mẫu chứng nhận: '
        . $template
    );

}


?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="utf-8">
<!-- Ép giao diện hiển thị đúng độ rộng Desktop (1160px) trên di động -->
<meta name="viewport" content="width=1160">

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<title>Giấy chứng nhận</title>

<style>

/* font chữ */
@font-face{
    font-family: 'FS';
    src: url('assets/fonts/FS BLONDESCRIPT-REGULAR.OTF') format('opentype'),
         url('assets/fonts/FS BLONDESCRIPT-REGULAR.TTF') format('truetype');
}

@font-face{
    font-family: 'CANDARA';
    src: url('assets/fonts/CANDARA.TTF') format('truetype');
}


body{
    margin:0;
    padding:20px 0;
    background:#f0f0f0;
    font-family: Arial, Helvetica, sans-serif;
    min-width: 1123px; /* Giữ kích thước trang luôn cố định */
    
    /* Chặn chọn văn bản và menu ngữ cảnh trên điện thoại */
    -webkit-touch-callout: none !important;
    -webkit-user-select: none !important;
    user-select: none !important;
}

.certificate-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}

.certificate{

    width:1123px;      /* A5 ngang cố định */
    height: 794px;     /* Cố định chiều cao A5 */
    margin:auto;

    position:relative;

    background:#fff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);

}

.certificate img{

    width:100%;
    height:100%;
    display:block;

    /* ĐÃ THÊM CHẶN: Vô hiệu hóa tính năng nhấn giữ lưu ảnh trên điện thoại */
    -webkit-touch-callout: none !important;
    -webkit-user-select: none !important;
    user-select: none !important;
    pointer-events: none !important; 

}


/* Họ tên */

.name{

    position:absolute;

    top:270px;

    left:0;
    right:0;

    text-align:center;
    
    font-family: 'FS', cursive, Arial;

    font-size:45px;

    font-weight:bold;

    color:#000;
    white-space: nowrap;

}

/* Lớp */

.class{

    position:absolute;

    top:340px;

    left:0;
    right:0;

    text-align:center;
    
    font-family: 'FS', cursive, Arial;

    font-size:35px;

    color:#000;
    white-space: nowrap;

}


/* Nội dung */

.content{

    position:absolute;

    top:390px;

    left:60px;

    right:60px;

    font-family: 'CANDARA', sans-serif, Arial;
    
    font-weight:bold;

    text-align:center;

    font-size:28px;

    line-height:1.35;

    color:#000;

    max-height: 125px;

    overflow: hidden;

}

.date{

    position:absolute;

    top:535px;

    left:570px;

    right:120px;

    text-align:center;
    
    font-family: 'Arial', sans-serif, Arial;

    font-style:italic;

    font-size:21px;

    line-height:1.6;

    color:#000;
    white-space: nowrap;

}

.print{

    text-align:center;

    margin-bottom:20px;

}

.print button{

    padding:10px 20px;

    border:none;

    background:#005baa;

    color:white;

    cursor:pointer;

    font-size:16px;

    border-radius:5px;

}


@media print {
    .print, .no-print {
        display: none !important;
    }

    body {
        background: white;
        padding: 0;
    }
}

</style>

</head>

<body>

<div class="print">

<button onclick="window.print()">

🖨 In chứng nhận

</button>

<button onclick="downloadCertificate()">

📥 Tải ảnh

</button>

</div>

<div class="no-print" style="text-align:right; margin-right: 90px">
    👁️ <?php echo number_format($luotxem); ?> lượt xem
</div>

<div class="certificate-wrapper">
<div class="certificate">

<img src="<?php echo $template; ?>">

<div class="name">
    
    <span style="font-weight:400 !important;font-size:40px;font-family: 'FS', cursive">Đồng chí</span>

<?php echo htmlspecialchars($row['hoten']); ?>

</div>

<div class="class">

Chi đoàn <?php echo htmlspecialchars($row['lop']); ?>

</div>

<div class="content">

<?php echo nl2br(htmlspecialchars($row['noidung'])); ?>

</div>

<div class="date">

Cần Thơ, ngày <?php echo htmlspecialchars($row['ngaycap']); ?>

</div>

</div>
</div>

<script>

function downloadCertificate(){

    const cert = document.querySelector('.certificate');

    html2canvas(cert, {
        scale: 2,
        useCORS: true,
        allowTaint: true
    }).then(canvas => {

        const imageUrl = canvas.toDataURL('image/png');
        
        // Kiểm tra nếu là điện thoại
        const isMobile = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent);

        if (isMobile) {
            // Trên điện thoại: Mở ảnh ra tab mới để nhấn giữ lưu ảnh
            const newTab = window.open();
            if (newTab) {
                newTab.document.write('<img src="' + imageUrl + '" style="width:100%; height:auto;"/>');
                newTab.document.write('<p style="text-align:center; font-size:18px; margin-top:20px;">Nhấn giữ vào ảnh để lưu về máy</p>');
            } else {
                window.location.href = imageUrl;
            }
        } else {
            // Trên máy tính: Tải về bình thường
            const link = document.createElement('a');
            link.download = 'GiayChungNhan_<?php echo preg_replace("/[^a-zA-Z0-9]/","_",$row["hoten"]); ?>.png';
            link.href = imageUrl;
            link.click();
        }

    });

}

</script>
<script>
// Chặn chuột phải và nhấn giữ trên CẢ Máy tính và Điện thoại
document.addEventListener('contextmenu', function (e) {
    e.preventDefault();
});

// Chặn các phím tắt xem nguồn / DevTools
document.addEventListener('keydown', function (e) {
    if (e.key === 'F12' || e.keyCode === 123) {
        e.preventDefault();
        return false;
    }

    if (e.ctrlKey && (e.key === 'u' || e.key === 'U' || e.keyCode === 85)) {
        e.preventDefault();
        return false;
    }

    if (e.ctrlKey && e.shiftKey && (
        e.key === 'I' || e.key === 'i' || e.keyCode === 73 ||
        e.key === 'J' || e.key === 'j' || e.keyCode === 74 ||
        e.key === 'C' || e.key === 'c' || e.keyCode === 67
    )) {
        e.preventDefault();
        return false;
    }

    if (e.ctrlKey && (e.key === 's' || e.key === 'S' || e.keyCode === 83)) {
        e.preventDefault();
        return false;
    }
});
</script>

</body>

</html>