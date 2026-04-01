<?php

if (isset($_POST['submit'])) {

    if (empty($_POST['password'])) {
        echo "<p style='color:red;'>Password is required</p>";
    } else {
        $password = $_POST['password'];

        // Strong password validation
        if (
            strlen($password) < 8 ||
            !preg_match("/[A-Z]/", $password) ||
            !preg_match("/[a-z]/", $password) ||
            !preg_match("/[0-9]/", $password) ||
            !preg_match("/[\W]/", $password)
        ) {
            echo "<p style='color:red;'>Password must be at least 8 characters and include uppercase, lowercase, number, and special character</p>";
        } else {
            echo "<p style='color:green;'>Strong Password ✔</p>";
        }
    }

} else {
    echo "Form not submitted properly";
}

?>