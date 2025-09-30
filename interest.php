<?php
// interest.php
// PHP function to compute compound interest
function compound($principal, $rate, $years) {
    return $principal * pow(1 + $rate, $years);
}

$principal = 100.0;
$rate = 0.05;
$years = 2;
$future = compound($principal, $rate, $years);

echo "Future value: $future";
?>
