<?php
$dbcon=mysqli_connect("localhost","manas","manas#123","store");
if ($dbcon){
    echo "GiftBasket Hub";
}
else{
    die("error conneting to database".mysqli_connect_error());
    exit(0);
}
?>