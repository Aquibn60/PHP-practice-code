<?php
$A = array(
    array(1, 2, 3),
    array(4, 5, 6)
);
print_r($A);
echo "<br>";

for($i = 0; $i < 3; $i++) {
    for($j = 0; $j < 3; $j++) {
        echo $A[$i][$j];
    }
    echo "<br>";
}


foreach($A as $row) {
    foreach($row as $value) {
        echo $value;
    }
    echo "<br>";
}
?>