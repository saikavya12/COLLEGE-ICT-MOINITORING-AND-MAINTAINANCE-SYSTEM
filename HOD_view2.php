<?php
session_start();
if (!$_SESSION['logged_in']) {
    header('location:/ICT_Project/ict/index.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOD view</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="HOD_view_style.css">
</head>

<body>
    <p class="heading">Department HOD Login</p>

    <nav>
        <img src="../img/ICT logo1.jpg" class="logo">
        <ul>
            <li><a href="#">View</a></li>
            <li><a href="../utils/logout.php" class="fas fa-user"></a></li>
        </ul>
    </nav>
    <section class="ict-form">

        <p class="title">Narayna Engineering College :: Nellore</p>

        <table class="form">
            <?php

            require_once '../utils/conn.php';
            $conn = connect();
            $i = 1;
            $dept = $_SESSION['dept'];

            // Query to check if the user exists
            $query = "SELECT * FROM request WHERE Department = '$dept' ORDER BY Id DESC";
            $result = mysqli_query($conn, $query);

            if (!$result) {
                die('Could not get data: ' . mysqli_connect_error());
            }
            ?>

            <table class=form border=1>
                <tr>
                    <th>Sno</th>
                    <th>Date</th>
                    <th>Department</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Problem Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                //this is to display your data
                while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                ?>
                    <tr>
                        <form action="hodstatus.php" method="post">
                            <td style="display: none;"><input type="text" name="sno" value="<?php echo $row['Id'] ?>"></td>
                            <td><input type="text" value="<?php echo $i++ ?>"> </td>
                            <td><input type="text" value="<?php echo $row['Date'] ?>"></td>
                            <td><input type="text" value="<?php echo $row['Department'] ?>"></td>
                            <td><input type="text" value="<?php echo $row['Item_Name'] ?>"></td>
                            <td><input type="text" value="<?php echo $row['Quantity'] ?>"></td>
                            <td><input type="text" value="<?php echo $row['Problem_Description'] ?>"></td>
                            <?php if ($row['HODStatus'] != '') { ?>
                                <td>
                                    <input type="text" value="<?php echo $row['HODStatus'] ?>">
                                </td>
                            <?php } else { ?>
                                <td>
                                    <select name="status" id="status">
                                        <option value="select">--Select--</option>
                                        <option value="Instruct">Instruct</option>
                                        <option value="Reject">Reject</option>
                                    </select>
                                </td>
                            <?php } ?>
                            <td><?php if ($row['HODStatus'] == '') { ?><input type="Submit" name="submit" value="Submit"><?php } ?></td>
                        </form>

                    </tr>

                <?php
                } //end while
                ?>
            </table>
            <form action="hodstatus.php" method="POST">
                <button class="btn" name="notify"> Notify
                </button>
            </form>

            <?php
            mysqli_close($conn);
            ?>


        </table>
    </section>
</body>

</html>