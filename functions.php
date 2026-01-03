<?php


/*
  Tìm giá trị lớn nhất giữa 2 số
 */
function max2($a, $b) {
    return ($a > $b) ? $a : $b;
}


  // Tìm giá trị nhỏ nhất giữa 2 số
 
function min2($a, $b) {
    return ($a < $b) ? $a : $b;
}

/**
 * Kiểm tra số nguyên tố
 * @param int $n Số cần kiểm tra
 * @return bool true nếu là số nguyên tố, false nếu không
 */
function isPrime(int $n): bool {
    if ($n < 2) return false;
    if ($n == 2) return true;
    if ($n % 2 == 0) return false;
    
    for ($i = 3; $i <= sqrt($n); $i += 2) {
        if ($n % $i == 0) return false;
    }
    return true;
}

/**
 * Tính giai thừa
 * @param int $n Số cần tính giai thừa (n >= 0)
 * @return int|null Kết quả giai thừa, null nếu n < 0
 */
function factorial(int $n) {
    if ($n < 0) return null;
    if ($n == 0 || $n == 1) return 1;
    
    $result = 1;
    for ($i = 2; $i <= $n; $i++) {
        $result *= $i;
    }
    return $result;
}

/**
 * Tính ước chung lớn nhất theo thuật toán Euclid
 * @param int $a Số thứ nhất
 * @param int $b Số thứ hai
 * @return int ƯCLN của a và b
 */
function gcd(int $a, int $b): int {
    $a = abs($a);
    $b = abs($b);
    
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}
?>