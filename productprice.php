<Doctype html>
    <html>
        <body>
            <form method="get">
                Enter price of 5 products:<br>
                Product 1: <input type="number" name="product1"><br>
                Product 2: <input type="number" name="product2"><br>
                Product 3: <input type="number" name="product3"><br>
                Product 4: <input type="number" name="product4"><br>
                Product 5: <input type="number" name="product5"><br>
                <input type="submit" value="Submit">
            </form>
            <?php
            $products = array(
                            "Product1" => $_GET['product1'],
                            "Product2" => $_GET['product2'],
                            "Product3" => $_GET['product3'],
                            "Product4" => $_GET['product4'],
                            "Product5" => $_GET['product5']
                        );
            $total = 0;
            foreach($products as $key => $value){
                echo $key." Price: ₹".$value."<br>";
                $total = $total + $value;
            }
            $average = $total / 5;
            echo "Total Price:" .$total."<br>";
            echo "Average Price: ₹".$average."<br>";
            print_r($products);
            ?>
    </html>
</Doctype>