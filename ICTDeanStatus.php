<?php

require_once '../utils/conn.php';
require_once '../utils/send_mail.php';
$conn = connect();

if (isset($_POST['submit'])) {
    $sno = $_POST['sno'];
    $query = "update request set ICTDeanStatus = 'Forward' where Id='$sno'";
    $result = mysqli_query($conn, $query);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['notify'])) {
    $query = "SELECT * FROM users WHERE user_name = 'HWEngineer'";
    $result = mysqli_query($conn, $query);
    $email = "";
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        $email = $row['email'];
    }
    sendMail($email, 'This is an alert message');
}


header('location:/ICT_Project/ict/ICT_Dean/ICT_dean_view.php');

mysqli_close($conn);
