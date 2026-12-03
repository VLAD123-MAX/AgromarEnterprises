<?php
    $companyname = $_POST['companyname'];
    $companyaddress = $_POST['companyaddress'];
    $companyemail = $_POST['companyemail'];
    $companynumber = $_POST['companynumber'];
    $sendername = $_POST['sendername'];
    $messagebody = $_POST['messagebody'];

    $conn = new mysqli('local' , 'root' , '' . 'test');
    if($conn->connect_error){
        die('connection Failed : '.$conn->connect_error);
    }else{
        $stmt - $conn->prepare("insert into registration(companyname, companyaddress, companyemail, companynumber, sendername, messagebody)
        values(?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss",$companyname, $companyaddress, $companyemail, $companynumber, $sendername, $messagebody);
        $stmt->execute();
        echo "registration Successfully...";
        $stmt->close();
        $conn->close();
    }
?>