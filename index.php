<?php
// index.php - Trang chính Lab 03
require_once "functions.php";

// Đọc tham số từ URL hoặc POST
$action = $_REQUEST["action"] ?? "home";
$a = isset($_REQUEST["a"]) ? (int)$_REQUEST["a"] : null;
$b = isset($_REQUEST["b"]) ? (int)$_REQUEST["b"] : null;
$n = isset($_REQUEST["n"]) ? (int)$_REQUEST["n"] : null;

$result = null;
$error = null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LAB03 - Mini Utility</title>
    <link rel="stylesheet" href="assets/css/style.css">
    
        
</head>
<body>
    <div class="container">
        <div class="header">
            <h2> LAB03 - Mini Utility</h2>
            <p>Bài làm của Lupy </p>
        </div>
        
        <div class="menu">
            <h3> Test nhanh qua URL:</h3>
            <a href="?action=max&a=10&b=22">Max (10, 22)</a>
            <a href="?action=min&a=10&b=22">Min (10, 22)</a>
            <a href="?action=prime&n=17">Prime (17)</a>
            <a href="?action=fact&n=6">Factorial (6)</a>
            <a href="?action=gcd&a=12&b=18">GCD (12, 18)</a>
            <a href="?action=home">Home</a>
        </div>
        
        <div class="content">
            <!-- Form nhập liệu -->
            <div class="form-section">
                <h3> Nhập dữ liệu và chọn chức năng</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="action">Chọn chức năng:</label>
                        <select name="action" id="action" required onchange="toggleInputs()">
                            <option value="">-- Chọn chức năng --</option>
                            <option value="max" <?= $action === 'max' ? 'selected' : '' ?>>Max - Tìm số lớn nhất</option>
                            <option value="min" <?= $action === 'min' ? 'selected' : '' ?>>Min - Tìm số nhỏ nhất</option>
                            <option value="prime" <?= $action === 'prime' ? 'selected' : '' ?>>Prime - Kiểm tra số nguyên tố</option>
                            <option value="fact" <?= $action === 'fact' ? 'selected' : '' ?>>Factorial - Tính giai thừa</option>
                            <option value="gcd" <?= $action === 'gcd' ? 'selected' : '' ?>>GCD - Tính ƯCLN</option>
                        </select>
                    </div>
                    
                    <div class="form-grid">
                        <div class="form-group" id="input-a">
                            <label for="a">Số a:</label>
                            <input type="number" name="a" id="a" value="<?= $a ?? '' ?>" placeholder="Nhập số a">
                        </div>
                        
                        <div class="form-group" id="input-b">
                            <label for="b">Số b:</label>
                            <input type="number" name="b" id="b" value="<?= $b ?? '' ?>" placeholder="Nhập số b">
                        </div>
                        
                        <div class="form-group" id="input-n">
                            <label for="n">Số n:</label>
                            <input type="number" name="n" id="n" value="<?= $n ?? '' ?>" placeholder="Nhập số n">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn"> Tính toán</button>
                </form>
            </div>
            
            <?php
            // Xử lý action và hiển thị kết quả
            if ($action !== "home" && $action !== "") {
                switch ($action) {
                    case "max":
                        if ($a !== null && $b !== null) {
                            $result = max2($a, $b);
                            echo "<div class='result'>";
                            echo "<h3> Tìm giá trị lớn nhất</h3>";
                            echo "<p>Giữa <strong>$a</strong> và <strong>$b</strong></p>";
                            echo "<div class='value'>Max = $result</div>";
                            echo "</div>";
                        } else {
                            echo "<div class='result error'>";
                            echo "<h3> Lỗi</h3>";
                            echo "<p>Vui lòng nhập đầy đủ số a và b!</p>";
                            echo "</div>";
                        }
                        break;
                    
                    case "min":
                        if ($a !== null && $b !== null) {
                            $result = min2($a, $b);
                            echo "<div class='result'>";
                            echo "<h3> Tìm giá trị nhỏ nhất</h3>";
                            echo "<p>Giữa <strong>$a</strong> và <strong>$b</strong></p>";
                            echo "<div class='value'>Min = $result</div>";
                            echo "</div>";
                        } else {
                            echo "<div class='result error'>";
                            echo "<h3> Lỗi</h3>";
                            echo "<p>Vui lòng nhập đầy đủ số a và b!</p>";
                            echo "</div>";
                        }
                        break;
                    
                    case "prime":
                        if ($n !== null) {
                            $result = isPrime($n);
                            echo "<div class='result'>";
                            echo "<h3> Kiểm tra số nguyên tố</h3>";
                            echo "<p>Số cần kiểm tra: <strong>$n</strong></p>";
                            if ($result) {
                                echo "<div class='value'> $n LÀ số nguyên tố</div>";
                            } else {
                                echo "<div class='value'> $n KHÔNG PHẢI số nguyên tố</div>";
                            }
                            echo "</div>";
                        } else {
                            echo "<div class='result error'>";
                            echo "<h3> Lỗi</h3>";
                            echo "<p>Vui lòng nhập số n!</p>";
                            echo "</div>";
                        }
                        break;
                    
                    case "fact":
                        if ($n !== null) {
                            $result = factorial($n);
                            if ($result === null) {
                                echo "<div class='result error'>";
                                echo "<h3> Lỗi</h3>";
                                echo "<p>Không tính được giai thừa của số âm!</p>";
                                echo "</div>";
                            } else {
                                echo "<div class='result'>";
                                echo "<h3> Tính giai thừa</h3>";
                                echo "<p>Số cần tính: <strong>$n</strong></p>";
                                echo "<div class='value'>$n! = $result</div>";
                                echo "</div>";
                            }
                        } else {
                            echo "<div class='result error'>";
                            echo "<h3> Lỗi</h3>";
                            echo "<p>Vui lòng nhập số n!</p>";
                            echo "</div>";
                        }
                        break;
                    
                    case "gcd":
                        if ($a !== null && $b !== null) {
                            $result = gcd($a, $b);
                            echo "<div class='result'>";
                            echo "<h3> Tính ước chung lớn nhất (ƯCLN)</h3>";
                            echo "<p>Của <strong>$a</strong> và <strong>$b</strong></p>";
                            echo "<div class='value'>GCD($a, $b) = $result</div>";
                            echo "</div>";
                        } else {
                            echo "<div class='result error'>";
                            echo "<h3> Lỗi</h3>";
                            echo "<p>Vui lòng nhập đầy đủ số a và b!</p>";
                            echo "</div>";
                        }
                        break;
                    
                    default:
                        echo "<div class='result error'>";
                        echo "<h3> Lỗi</h3>";
                        echo "<p>Chức năng không hợp lệ!</p>";
                        echo "</div>";
                        break;
                }
            } 
            ?>
            
            <div class="lab-section">
                <h3> Các bài tập khác trong Lab 03:</h3>
                <a href="bai1_grade.php?score=8.5"> Bài 1 - Phân loại điểm (if/elseif/else)</a>
                <a href="bai2_calc.php?a=10&b=3&op=mul"> Bài 2 - Máy tính mini (switch-case)</a>
                <a href="bai3_loops.php?n=25"> Bài 3 - Vòng lặp (for/while/foreach)</a>
            </div>
        </div>
    </div>
    
    
</body>
</html>