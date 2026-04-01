<?php
$rows = 5;
for ($i = 1; $i <= $rows; $i++) {
    for ($j = 0; $j < $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
for ($i = $rows-1; $i >= 1; $i--) {
    for ($j = 0; $j < $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
?>