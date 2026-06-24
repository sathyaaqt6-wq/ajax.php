<?php
    require 'conn.php';
    global $conn;
    if(isset($_POST['id'])){
        $id=(int)$_POST['id'];
        $delete="DELETE FROM tbl_employee WHERE id=$id";
        $rs=$conn->query($delete);
        if($rs){
            echo 'success';
        }
    }
?>