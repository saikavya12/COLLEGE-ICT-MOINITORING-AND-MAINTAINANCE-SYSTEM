<?php
require_once '../utils/conn.php';
require '../utils/send_mail.php';
session_start();
$conn = connect();
if (!$_SESSION['logged_in']) {
    header('location:/ICT_Project/ict/index.php');
}
if (isset($_POST['submit'])) {
    $date = $_POST['date'];
    $department = $_POST['dept'];
    $itemname = $_POST['itemname'];
    $qty = $_POST['qty'];
    $problemdesc = $_POST['problemdesc'];

    for ($i = 0; $i < count($qty); $i++) {
        $query = "insert into request (Date,Department,Item_Name,Quantity,problem_Description) values (STR_TO_DATE('$date', '%Y-%m-%d'),'$department','$itemname[$i]','$qty[$i]','$problemdesc[$i]')";
        $result = mysqli_query($conn, $query);
    }

    $dept = $_SESSION['dept'];
    $dept .= "_HOD";
    $query = "SELECT * FROM users WHERE user_id = '$dept'";
    $result = mysqli_query($conn, $query);
    $email = "";
    while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
        $email = $row['email'];
    }
    sendMail($email, 'This is an alert message');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incharge request</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="request_styling.css">
</head>

<body>
    <p class="heading">Lab Incharge Login</p>
    <nav>
        <img src="../img/ICT logo1.jpg" class="logo">
        <ul>
            <li><a href="incharge_login.html">Home</a></li>
            <li><a href="request.php">Request</a></li>
            <li><a href="incharge_view.php">View Status</a></li>
            <li><a href="../utils/logout.php" class="fas fa-user"></a></li>
        </ul>
    </nav>
    <section class="ict-form">
        <p class="title">Narayna Engineering College :: Nellore</p>

        <form action="request.php" method="post">
            <p class="date"><label for="date">Date:<nbsp> </nbsp><input type="date" name="date" id="date" required></label></p>
            <p class="dname"><label for="dname">Department:<nbsp> </nbsp>
                    <select name="dept" id="dept" required>
                        <option value="select">--Select--</option>
                        <option value="CSE">CSE</option>
                        <option value="MCA">MCA</option>
                        <option value="EEE">EEE</option>
                        <option value="ECE">ECE</option>
                        <option value="MECH">MECH</option>
                        <option value="CIVIL">CIVIL</option>
                        <option value="MBA">MBA</option>
                    </select></label></p>
            <table class="form" id="_table">
                <thead class="action_container">
                    <tr>
                        <th width="30%"><label for="itemname" name="itemname" id="itemname" required>Item Name</label>
                        </th>
                        <th width="10%"><label for="qty" name="qty" id="qty" required>Quantity</label></th>
                        <th><label for="problemdesc" name="problemdesc" id="problemdesc" required>Problem
                                Description</label></th>
                        <div>
                            <td><button type="button" class="success" onclick="create_tr('table_body')">Add Row</button>
                            </td>
                        </div>
                        </th>
                    </tr>
                </thead>

                <tbody id="table_body">
                    <tr>
                        <td><input type="text" name="itemname[]" Placeholder="keyboard"></td>
                        <td><input type="text" name="qty[]" placeholder="3"></td>
                        <td><input type="text" name="problemdesc[]" cols="15" rows="3" placeholder="keys are not working">
                        </td>
                        <div>
                            <td><button class="remove" onclick="remove_tr(this)">Remove</button></td>
                        </div>
                    </tr>
                </tbody>
            </table>
            <div class="sub"><input type="submit" name="submit" value="Submit" id="submit">

            </div>
        </form>
    </section>
    <script src="request_script.js" type="text/Javascript"></script>
</body>

</html>