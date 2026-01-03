<?php
// Bài 1 - Phân loại điểm

$score = isset($_GET["score"]) ? (float)$_GET["score"] : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 1 - Phân loại điểm</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .result { padding: 15px; border-radius: 5px; margin-top: 20px; }
        .success { background-color: #d4edda; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; border: 1px solid #f5c6cb; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Bài 1 - Phân loại điểm</h2>
    
    <?php
    if ($score === null) {
        echo "<div class='result error'>Hãy truyền tham số ?score=... (Ví dụ: ?score=8.5)</div>";
    } elseif ($score < 0 || $score > 10) {
        echo "<div class='result error'>Điểm không hợp lệ! Điểm phải nằm trong khoảng từ 0 đến 10.</div>";
    } else {
        // Phân loại điểm
        if ($score >= 8.5) {
            $classification = "Giỏi";
        } elseif ($score >= 7.0) {
            $classification = "Khá";
        } elseif ($score >= 5.0) {
            $classification = "Trung bình";
        } else {
            $classification = "Yếu";
        }
        
        echo "<div class='result success'>";
        echo "<strong>Điểm:</strong> " . number_format($score, 1) . " – <strong>Xếp loại:</strong> $classification";
        echo "</div>";
    }
    ?>
    
    <p style="margin-top: 30px;">
        <strong>Test nhanh:</strong><br>
        <a href="?score=8.2">Điểm 8.2</a> | 
        <a href="?score=6.5">Điểm 6.5</a> | 
        <a href="?score=4.0">Điểm 4.0</a> | 
        <a href="?score=12">Điểm 12 (lỗi)</a>
    </p>
    
    <p><a href="index.php">← Quay lại trang chính</a></p>
</body>
</html>