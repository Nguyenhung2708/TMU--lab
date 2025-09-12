<?php
// Câu 8. Viết function giải phương trình bậc 2.
function giaiPTBac2($a, $b, $c) {
    if ($a == 0) {
        return $b == 0 ? ($c == 0 ? "Vô số nghiệm" : "Vô nghiệm") : "Nghiệm: x = " . (-$c / $b);
    }
    $delta = $b * $b - 4 * $a * $c;
    if ($delta < 0) return "Phương trình vô nghiệm";
    if ($delta == 0) return "Nghiệm kép: x = " . (-$b / (2 * $a));
    $x1 = (-$b + sqrt($delta)) / (2 * $a);
    $x2 = (-$b - sqrt($delta)) / (2 * $a);
    return "Nghiệm x1 = $x1, x2 = $x2";
}

// Câu 9. Viết function in ra màn hình chữ nhật rỗng có kích thước 5x7 sử dụng dấu sao (dùng vòng lặp).
function inChuNhatRong($rows = 5, $cols = 7) {
    for ($i = 1; $i <= $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            if ($i == 1 || $i == $rows || $j == 1 || $j == $cols) {
                echo "*";
            } else {
                echo " ";
            }
        }
        echo "\n";
    }
}

// Câu 10. Viết function tính trung bình cộng của mảng.
function tinhTrungBinhMang($arr) {
    if (empty($arr)) return 0;
    return array_sum($arr) / count($arr);
}

// Test câu 8: Giải phương trình bậc 2
echo "<h2>Test câu 8: Giải phương trình bậc 2</h2>";
$testCases8 = [
    [1, -5, 6],    // 2 nghiệm phân biệt
    [1, 2, 1],     // nghiệm kép
    [1, 1, 1],     // vô nghiệm
    [0, 2, 1],     // bậc 1
    [0, 0, 0]      // vô số nghiệm
];

foreach ($testCases8 as $i => $test) {
    echo "Test " . ($i + 1) . ": ";
    echo "($test[0])x² + ($test[1])x + ($test[2]) = 0 <br>";
    echo "Kết quả: " . giaiPTBac2($test[0], $test[1], $test[2]) . "<br><br>";
}

// Test câu 9: In chữ nhật rỗng
echo "<h2>Test câu 9: In chữ nhật rỗng 5x7</h2>";
echo "<div style='font-family: monospace; white-space: pre;'>";
inChuNhatRong();
echo "</div>";

// Test câu 10: Tính trung bình cộng mảng
echo "<h2>Test câu 10: Tính trung bình cộng mảng</h2>";
$testCases10 = [
    [1, 2, 3, 4, 5],       // mảng số dương
    [10, -5, 7, 15, -2],   // mảng hỗn hợp
    [-1, -2, -3],          // mảng số âm
    [100],                 // mảng 1 phần tử
    []                     // mảng rỗng
];

foreach ($testCases10 as $i => $arr) {
    echo "Test " . ($i + 1) . ": ";
    echo "Mảng [" . implode(", ", $arr) . "] ";
    echo "=> Trung bình: " . tinhTrungBinhMang($arr) . "<br>";
}
?>