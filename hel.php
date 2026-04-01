<?php
// Marks of 6 subjects
$marks = array(78, 85, 92, 66, 74, 88);

// Total marks
$total = array_sum($marks);

// Average
$average = $total / count($marks);

// Percentage (each subject out of 100)
$percentage = ($total / 600) * 100;

// Highest and Lowest marks
$highest = max($marks);
$lowest  = min($marks);

// Difference
$difference = $highest - $lowest;

// Output
echo "Marks: " . implode(", ", $marks) . "<br>";
echo "Total Marks: " . $total . "<br>";
echo "Average Marks: " . number_format($average, 2) . "<br>";
echo "Percentage: " . number_format($percentage, 2) . "%<br>";
echo "Highest Marks: " . $highest . "<br>";
echo "Lowest Marks: " . $lowest . "<br>";
echo "Difference (Highest - Lowest): " . $difference;
?>
