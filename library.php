<?php
$library = [
    ["Name" => "A", "Membership" => "Active"],
    ["Name" => "B", "Membership" => "Expired"],
    ["Name" => "C", "Membership" => "Active"],
    ["Name" => "D", "Membership" => "Suspended"],
    ["Name" => "E", "Membership" => "Active"]
    ];

foreach ($library as $member) {
    if ($member["Membership"] == "Expired") {
        continue;
    }
    echo $member["Name"] . " is eligible to borrow books.<br>";
}
?>