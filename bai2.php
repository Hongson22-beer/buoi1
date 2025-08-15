<?php
// Tổng số sách
$total_books = 100;

// Số sách mỗi trang
$limit = 10;

// Xác định trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Tính vị trí bắt đầu
$start = ($page - 1) * $limit;

// Tính tổng số trang
$total_pages = ceil($total_books / $limit);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách sách</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffffff;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            border-collapse: collapse;
            margin: 0 auto;
            width: 80%;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #00d9ffff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .pagination {
            text-align: center;
            margin-top: 15px;
        }
        .pagination a, .pagination strong {
            display: inline-block;
            padding: 8px 12px;
            margin: 2px;
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid #ccc;
            color: #333;
            background: white;
            transition: 0.3s;
        }
        .pagination a:hover {
            background-color: #4CAF50;
            color: white;
            border-color: #00ff08ff;
        }
        .pagination strong {
            background-color: #4CAF50;
            color: white;
            border-color: #4CAF50;
        }
    </style>
</head>
<body>

<h2>Danh sách sách</h2>

<table>
    <tr>
        <th>STT</th>
        <th>Tên sách</th>
        <th>Nội dung sách</th>
    </tr>
    <?php
    // In dữ liệu cho trang hiện tại
    for ($i = $start + 1; $i <= min($start + $limit, $total_books); $i++) {
        echo "<tr>";
        echo "<td>$i</td>";
        echo "<td>Tensach$i</td>";
        echo "<td>Noidung$i</td>";
        echo "</tr>";
    }
    ?>
</table>

<div class="pagination">
    <?php
    // Nút "Trang trước"
    if ($page > 1) {
        echo "<a href='?page=" . ($page - 1) . "'>« Trang trước</a>";
    }

    // Hiển thị số trang
    for ($p = 1; $p <= $total_pages; $p++) {
        if ($p == $page) {
            echo "<strong>$p</strong>";
        } else {
            echo "<a href='?page=$p'>$p</a>";
        }
    }

    // Nút "Trang sau"
    if ($page < $total_pages) {
        echo "<a href='?page=" . ($page + 1) . "'>Trang sau »</a>";
    }
    ?>
</div>

</body>
</html>
