<?php
$a = 10;
$b = 15;
$c = 30;
function total($x, $y, $z) {
    return $x + $y + $z;
}

$t = total($a, $b, $c);
$m = 100;
$p = function($n) use ($m) {
    return ($n / $m) * 100;
};

$per = $p($t);
$sq = fn($n) => $n * $n;
$r = $sq($t);

echo "Total: " . $t . "<br>";
echo "Percentage: " . $per . "%<br>";
echo "Square: " . $r;
?>