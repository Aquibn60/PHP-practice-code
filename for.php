<?php
$user = array(1,2,3);

echo $user[0];   

print_r($user); 

for($i = 0; $i < 3; $i++){
    echo $user[$i];  
}


foreach($user as $value){
    echo $value;
}

echo "Try programiz.pro";
?>