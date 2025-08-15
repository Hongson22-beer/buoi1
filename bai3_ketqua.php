<?php
require 'bai3_functions.php';

// Lấy dữ liệu từ form
$pheptinh = $_POST['pheptinh'];
$so1 = (float)$_POST['so1'];
$so2 = (float)$_POST['so2'];

// Xử lý phép tính
switch ($pheptinh) {
    case 'cong':
        $ketqua = tong($so1, $so2);
        $tenPT = "Cộng";
        break;
    case 'tru':
        $ketqua = hieu($so1, $so2);
        $tenPT = "Trừ";
        break;
    case 'nhan':
        $ketqua = tich($so1, $so2);
        $tenPT = "Nhân";
        break;
    case 'chia':
        $ketqua = thuong($so1, $so2);
        $tenPT = "Chia";
        break;
}

// Kiểm tra tính chất số
$so1_nguyento = laNguyenTo($so1) ? "là số nguyên tố" : "không phải số nguyên tố";
$so2_nguyento = laNguyenTo($so2) ? "là số nguyên tố" : "không phải số nguyên tố";

$so1_chan = laSoChan($so1) ? "là số chẵn" : "là số lẻ";
$so2_chan = laSoChan($so2) ? "là số chẵn" : "là số lẻ";
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kết quả phép tính</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
        }
        .container {
        width: 300px;                  
        padding: 12px;                 
        border-radius: 15px;          
        background-color: #fff;      
        box-shadow: 0 0 15px rgba(0,0,0,0.1); 
        margin: 50px auto;             
        text-align: center;            
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        p {
            font-size: 16px;
            margin: 8px 0;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background: #00ddffff;
            color: white;
            padding: 8px 14px;
            border-radius: 4px;
        }
        a:hover {
            background: #00fbffff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>KẾT QUẢ PHÉP TÍNH TRÊN HAI SỐ</h2>
    <p>Phép tính: <b><?php echo $tenPT; ?></b></p>
    <p>Số 1: <?php echo $so1; ?> (<?php echo $so1_nguyento; ?>, <?php echo $so1_chan; ?>)</p>
    <p>Số 2: <?php echo $so2; ?> (<?php echo $so2_nguyento; ?>, <?php echo $so2_chan; ?>)</p>
    <p>Kết quả: <b><?php echo $ketqua; ?></b></p>

    <a href="bai3_index.php">Quay lại trang trước</a>
</div>
</body>
</html>
