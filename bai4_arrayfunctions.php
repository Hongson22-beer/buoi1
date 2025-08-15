<?php
// Hàm tìm giá trị lớn nhất
function findMax($arr) {
    return max($arr);
}

// Hàm tìm giá trị nhỏ nhất
function findMin($arr) {
    return min($arr);
}

// Hàm tính tổng các phần tử
function sumArray($arr) {
    return array_sum($arr);
}

// Hàm kiểm tra phần tử có trong mảng
function isInArray($value, $arr) {
    return in_array($value, $arr);
}

// Hàm sắp xếp tăng dần
function sortArrayAsc($arr) {
    sort($arr);
    return $arr;
}
?>
