<?php
$arr = array("apple", "banana", "mango", "orange");

$a = "mango";

if (in_array($a, $arr)) {
    $p = array_search($a, $arr);
    echo ("Element present");
    echo $p;
}
?>