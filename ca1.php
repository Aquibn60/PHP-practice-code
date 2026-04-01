<!DOCTYPE html>
<html>
<body>

<form method="post">
Name: <input type="text" name="name"><br>
Roll: <input type="text" name="roll"><br>
Mark1: <input type="number" name="m1"><br>
Mark2: <input type="number" name="m2"><br>
Mark3: <input type="number" name="m3"><br>
Practical: <input type="radio" name="practical" value="yes"> Yes
           <input type="radio" name="practical" value="no"> No <br>
<input type="submit" name="submit">
</form>

<?php

if(isset($_POST['submit'])){

$name=$_POST['name'];
$roll=$_POST['roll'];
$m1=$_POST['m1'];
$m2=$_POST['m2'];
$m3=$_POST['m3'];

if($m1>100 || $m1<0 || $m2>100 || $m2<0 || $m3>100 || $m3<0){
echo "Invalid Marks Entered";
}

$avg = ($m1+$m2+$m3)/3;
echo "Average Marks: ".$avg."<br>";

if($avg<40){
echo "Fail";
}elseif($avg>=40 && $avg<=59){
echo "Grade C";
$g="C";
}elseif($avg>=60 && $avg<=74){
echo "Grade B";
$g="B";
}elseif($avg>=75 && $avg<=89){
echo "Grade A";
$g="A";
}else{
echo "Grade A+";
$g="A+";
}

$grace=0;
$bonus=0;
if($avg>=38 && $avg<40){
$grace=$grace+2;
}
if($avg>85){
$bonus=$bonus+5;
}
$finalavg=$avg+$grace+$bonus;
if($finalavg>100){
$finalavg=100;
}

echo"<br>"."<br>";
echo "Final Result: "."<br>";
echo "Student Name:".$name."<br>";
echo "Roll No:".$roll."<br>";
echo "Marks: ".$m1.", ".$m2.", ".$m3."<br>";
echo "Average Marks: ".$avg."<br>";
echo "Grace Marks: ".$grace."<br>";
echo "Bonus Marks: ".$bonus."<br>";
echo "Final Average: ".$finalavg."<br>";
echo "Grade: ".$g."<br>";

if($avg>=40){
echo "Passed";
}else{
echo "Failed";
}

}

?>

</body>
</html>