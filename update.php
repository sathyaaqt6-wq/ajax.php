<?php
    global $conn;
    require 'conn.php';
    $id=$_POST['id']??'';
    $employee=$_POST['employee'] ??'';
    $position=$_POST['position'] ??'';
    $salary=$_POST['salary'] ??'';

    if($_FILES ['file']['employee']){
        $file=$_FILES['file']['employee'];
        $tmp_name=$_FILES['file']['tmp_name'];
        $path='images/'.time().'-'.$file;
        move_uploaded_file($tmp_name,$path);
        $update="UPDATE tbl_employee SET employee='$employee',
        position='$position', salary='$salary', profile='$path' WHERE id=$id";
    }
    else{
        $update="UPDATE tbl_employee SET employee='$employee',
        position='$position', salary='$salary' WHERE id='$id'";
    }
    $rs=$conn->query($update);
    if($rs){
        echo'success';
    }

?>