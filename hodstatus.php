<?php

require_once '../utils/conn.php';
require_once '../utils/send_mail.php';

$conn = connect();

// Query to check if the user exists
if (isset($_POST['submit'])) {
	$sno = $_POST['sno'];
	$status = $_POST['status'];
	$query = "update request set HODStatus = '$status' where Id='$sno'";
	$result = mysqli_query($conn, $query);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['notify'])) {
	$query = "SELECT * FROM users WHERE user_name = 'Principal'";
	$result = mysqli_query($conn, $query);
	$email = "";
	while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
		$email = $row['email'];
	}
	echo $email;
	sendMail($email, 'This is an alert message');
}

header('location:/ICT_Project/ict/HOD/HOD_view2.php');
mysqli_close($conn);
