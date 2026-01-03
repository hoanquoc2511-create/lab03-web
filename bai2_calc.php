<?php
// Bài 2 - Máy tính mini

$a = (float)($_GET["a"] ?? 0);
$b = (float)($_GET["b"] ?? 0);
$op = $_GET["op"] ?? "add"; // add|sub|mul|div
$result = null;
$error = null;

switch ($op) {
    case "add":
        $result = $a + $b;
        $opSymbol = "+";
        break;
    
    case "sub":
        $result = $a - $b;
        $opSymbol = "-";
        break;
    
    case "mul":
        $result = $a * $b;
        $opSymbol = "×";
        break;
    
    case "div":
        if ($b == 0) {
            $error = "Không chia được cho 0";
        } else {
            $result = $a / $b;
        }
        $opSymbol = "÷";
        break;
    
    default:
        $error = "Phép tính không hợp lệ! Sử dụng: add, sub, mul, div";
        break;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 2 - Máy tính mini</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .result { padding: 15px; border-radius: 5px; margin-top: 20px; font-size: 18px; }
        .success { background-color: #d4edda; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; border: 1px solid #f5c6cb; }
        a { color: #007bff; text-decoration: none; margin-right: 10px; }
    </style>
</head>
<body>
    <h2>Bài 2 - Máy tính mini</h2>
    
    <?php
    if ($error) {
        echo "<div class='result error'>$error</div>";
    } else {
        echo "<div class='result success'>";
        echo "<strong>$a $opSymbol $b = " . number_format($result, 2) . "</strong>";
        echo "</div>";
    }
    ?>
    
    <p style="margin-top: 30px;">
        <strong>Test nhanh:</strong><br>
        <a href="?a=10&b=3&op=add">10 + 3</a>
        <a href="?a=10&b=3&op=sub">10 - 3</a>
        <a href="?a=10&b=3&op=mul">10 × 3</a>
        <a href="?a=10&b=3&op=div">10 ÷ 3</a><br>
        <a href="?a=10&b=0&op=div">10 ÷ 0 (lỗi)</a>
    </p>
    
    <p><a href="index.php">← Quay lại trang chính</a></p>
</body>
</html>