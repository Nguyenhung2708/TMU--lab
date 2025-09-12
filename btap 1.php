<?php
$chuoiGoc = "World";
$them = "Hello ";

// Độ dài mới = độ dài gốc + độ dài chuỗi thêm
$doDaiMoi = strlen($chuoiGoc) + strlen($them);

// Dùng str_pad để thêm chuỗi vào đầu
$ketQua = str_pad($chuoiGoc, $doDaiMoi, $them, STR_PAD_LEFT);

echo $ketQua; // Kết quả: Hello World
?>
