<?php
require 'bai4_arrayfunctions.php';

$result = "";
if (isset($_POST['process'])) {
    $input = trim($_POST['numbers']);
    $checkValue = trim($_POST['checkValue']);

    if ($input !== "") {
        $arr = array_map('floatval', explode(',', $input));

        $max = findMax($arr);
        $min = findMin($arr);
        $sum = sumArray($arr);
        $sorted = sortArrayAsc($arr);
        $isIn = isInArray($checkValue, $arr);

        $result .= "<p><b>Mảng ban đầu:</b> " . implode(", ", $arr) . "</p>";
        $result .= "<p><b>Giá trị lớn nhất:</b> $max</p>";
        $result .= "<p><b>Giá trị nhỏ nhất:</b> $min</p>";
        $result .= "<p><b>Tổng các phần tử:</b> $sum</p>";
        $result .= "<p><b>Mảng sau sắp xếp:</b> " . implode(", ", $sorted) . "</p>";
        $result .= "<p><b>Giá trị $checkValue</b> " . ($isIn ? "có" : "không") . " trong mảng</p>";
    } else {
        $result = "<p style='color:red'>⚠ Vui lòng nhập mảng!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xử lý mảng</title>
    <link rel="stylesheet" href="bai4_style.css">
</head>
<body>
<div class="container">
    <h2>CHƯƠNG TRÌNH XỬ LÝ MẢNG</h2>
    <form method="post" class="form-box">
        <div class="form-group">
            <label>Nhập mảng (các số cách nhau bằng dấu phẩy):</label>
            <input type="text" name="numbers" autocomplete="off" value="<?= isset($_POST['numbers']) ? $_POST['numbers'] : '' ?>">
        </div>

        <div class="form-group">
            <label>Nhập giá trị cần kiểm tra:</label>
            <input type="text" name="checkValue" autocomplete="off" value="<?= isset($_POST['checkValue']) ? $_POST['checkValue'] : '' ?>">
        </div>

        <button type="submit" name="process">Kiểm Tra</button>
    </form>

    <?php if ($result): ?>
    <div class="result-box">
        <?= $result ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
