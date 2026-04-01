<?php
$quantity=10;
$price=50;
$Total=function($quantity,$price){
    return $quantity*$price;
};

$discount=fn($Total)=> $Total-($Total*0.10);

function gst($Total){
    $Rate=0.18;
    return $Total+($Total*$Rate);
}

function display(): void{
    global $quantity, $price, $Total, $discount, $gst;
    $subtotal=$Total($quantity,$price);
    $discountedAmount=$discount($subtotal);
    $finalAmount=gst($discountedAmount);

    echo "----- FINAL BILL -----<br>";
    echo "Quantity: " . $quantity . "<br>";
    echo "Price per item: ₹" . $price . "<br>";
    echo "Subtotal: ₹" . $subtotal . "<br>";
    echo "After Discount: ₹" . $discountedAmount . "<br>";
    echo "Final Amount (Including GST): ₹" . $finalAmount . "<br>";
}
display();
?>