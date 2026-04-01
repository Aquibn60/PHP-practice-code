<!DOCTYPE html>
<html>
    <body>
        <form method="get">
            Enter Marks for student <br>
            Student 1: <input type="number" name="student1"><br>
            Student 2: <input type="number" name="student2"><br>
            Student 3: <input type="number" name="student3"><br>
            Student 4: <input type="number" name="student4"><br>
            Student 5: <input type="number" name="student5"><br>
            <input type="submit" value="Submit">
        </form>
        <?php
        $marks = array($_GET['student1'], $_GET['student2'], $_GET['student3'], $_GET['student4'], $_GET['student5']);   
        $total = 0;

        for($i=0; $i<5; $i++){
        echo "Student ".($i+1)." Marks: ".$marks[$i]."<br>";
        $total = $total + $marks[$i];
        }

        $average = $total / 5;
        echo "Average Marks: ".$average;
        ?>
    </body>
</html>
