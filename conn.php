<?php
    try{
        $conn = mysqli_connect ('localhost','root','','table_product');
    // echo 123;
        }catch(Exception $e){
        echo $e->getMessage();
    }


?>
