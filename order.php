<?php
$orders = [
    ["id" => 101, "status" => "Completed"],
    ["id" => 102, "status" => "Completed"],
    ["id" => 103, "status" => "Payment Failed"],
    ["id" => 104, "status" => "Completed"]
];
foreach ($orders as $order) {
    if ($order["status"] == "Payment Failed") {
        echo "Payment failed for Order ID " . $order["id"];
        break;
    }
    echo "Order Processed Order ID: " . $order["id"]."<br>";
}
?>
