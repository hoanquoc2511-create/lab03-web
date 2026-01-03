<?php
// Bài 3 - Vòng lặp

$n = isset($_GET["n"]) ? (int)$_GET["n"] : 25;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3 - Vòng lặp</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 50px auto; padding: 20px; }
        table { border-collapse: collapse; margin: 20px 0; }
        table td, table th { border: 1px solid #ddd; padding: 8px; text-align: center; min-width: 50px; }
        table th { background-color: #4CAF50; color: white; }
        .section { margin-bottom: 40px; padding: 20px; background-color: #f9f9f9; border-radius: 5px; }
        a { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Bài 3 - Vòng lặp</h2>
    
    <!-- Phần A: Bảng cửu chương -->
    <div class="section">
        <h3>A) Bảng cửu chương (1-9)</h3>
        <table>
            <tr>
                <th>×</th>
                <?php for ($i = 1; $i <= 9; $i++): ?>
                    <th><?php echo $i; ?></th>
                <?php endfor; ?>
            </tr>
            <?php for ($i = 1; $i <= 9; $i++): ?>
                <tr>
                    <th><?php echo $i; ?></th>
                    <?php for ($j = 1; $j <= 9; $j++): ?>
                        <td><?php echo $i * $j; ?></td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>
    </div>
    
    <!-- Phần B: Tính tổng chữ số -->
    <div class="section">
        <h3>B) Tính tổng chữ số của n = <?php echo $n; ?></h3>
        <?php
        $temp = abs($n);
        $sum = 0;
        
        while ($temp > 0) {
            $digit = $temp % 10;
            $sum += $digit;
            $temp = (int)($temp / 10);
        }
        
        echo "<p><strong>Kết quả:</strong> Tổng các chữ số của $n là: <strong>$sum</strong></p>";
        ?>
        <p>
            <strong>Test khác:</strong> 
            <a href="?n=12345">n=12345</a> | 
            <a href="?n=9876">n=9876</a> | 
            <a href="?n=100">n=100</a>
        </p>
    </div>
    
    <!-- Phần C: In số lẻ từ 1 đến N -->
    <div class="section">
        <h3>C) Các số lẻ từ 1 đến <?php echo min($n, 15); ?> (dừng khi vượt 15)</h3>
        <?php
        echo "<p><strong>Các số lẻ:</strong> ";
        
        for ($i = 1; $i <= $n; $i++) {
            // Bỏ qua số chẵn
            if ($i % 2 == 0) {
                continue;
            }
            
            // Dừng khi vượt 15
            if ($i > 15) {
                break;
            }
            
            echo $i . " ";
        }
        
        echo "</p>";
        ?>
        <p>
            <strong>Test khác:</strong> 
            <a href="?n=10">N=10</a> | 
            <a href="?n=20">N=20</a> | 
            <a href="?n=30">N=30</a>
        </p>
    </div>
    
    <p><a href="index.php">← Quay lại trang chính</a></p>
</body>
</html>