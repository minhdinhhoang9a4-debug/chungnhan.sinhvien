<?php

$name =
isset($_GET['name'])
? $_GET['name']
: '';

// Chuẩn hóa Unicode (NFC) để xử lý dứt điểm các lỗi dấu như Thùy / Thuỳ
if (class_exists('Normalizer')) {
    $name = Normalizer::normalize($name, Normalizer::FORM_C);
}

$api =
'https://script.google.com/macros/s/AKfycbySqX92sEK_9e5L63QlIhSQbQdKht9skrRTJ6QpgSyDVxdV27MQ4jNpFyqab1Z--hAm/exec';

function getData($url){

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Quan trọng
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

    $data = curl_exec($ch);

    curl_close($ch);

    return $data;
}

$json =
getData(
$api.
'?name='.
urlencode($name)
);

$data = json_decode($json, true);

if(!$data){

echo '
<div class="alert alert-warning">
Không tìm thấy dữ liệu
</div>
';

exit;

}


echo '

<table class="table table-bordered">

<thead>

<tr>

<th>Họ tên</th>

<th>Chi đoàn</th>

<th>Hoạt động</th>

<th>Chứng nhận</th>

</tr>

</thead>

<tbody>

';

foreach($data as $row){

$link =
urlencode(
base64_encode(
json_encode($row)
)
);

echo '

<tr>

<td>'.$row['hoten'].'</td>

<td>'.$row['lop'].'</td>

<td>'.$row['noidung'].'</td>

<td>

<a

target="_blank"

class="btn btn-success btn-sm"

href="view.php?data='.$link.'">

Xem chứng nhận

</a>

</td>

</tr>

';

}

echo '

</tbody>

</table>

';