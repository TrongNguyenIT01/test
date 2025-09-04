<?php
    $servername ="localhost";
    $username ="toanhocd_hostweb";
    $password ="Password_login_23BITV01";
    $db_name= "toanhoccd_login_ck";
    $conn= new mysqli($servername, $username, $password , $db_name , 3306);

    if($conn->connect_error){
        die("Đăng Nhập Thất Bại".$conn->connection_error);
    }else{echo " "; }
    
?>