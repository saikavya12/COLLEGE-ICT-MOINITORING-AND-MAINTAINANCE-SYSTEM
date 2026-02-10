<?php
require_once '../utils/conn.php';
session_start();
$conn = connect();
if (!$_SESSION['logged_in']) {
    header('location:/ICT_Project/ict/index.php');
}
$dept = $_SESSION['dept'];
$sql = "SELECT * FROM request WHERE Department = '$dept'";
$result = mysqli_query($conn, $sql);
$i = 1;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Incharge View</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="incharge_view_ style.css" />
</head>

<body>
    <p class="heading">Lab Incharge Login</p>

    <nav>
        <img src="../img/ICT logo1.jpg" class="logo" />
        <ul>
            <li><a href="incharge_login.html">Home</a></li>
            <li><a href="request.php">Request</a></li>
            <li><a href="incharge_view.php">View Status</a></li>
            <li><a href="../utils/logout.php" class="fas fa-user"></a></li>
        </ul>
    </nav>
    <section class="ict-form">
        <form action=".php" method="post">
            <table class="form">
                <thead class="action_container">
                    <tr>
                        <th><label for="sno">Sno</label></th>
                        <th><label for="dept">Department</label></th>
                        <th><label for="name">Item Name</label></th>
                        <th><label for="desc">Problem description</label></th>
                        <th><label for="qty">Quantity</label></th>
                        <th><label for="HODs">HOD Status</label></th>
                        <th><label for="prins">Principal Status</label></th>
                        <th><label for="ICTs">ICT Dean Status</label></th>
                        <th><label for="HWEngs">HW Engineer Status</label></th>
                        <th><label for="HWEngs">HW Engineer Remarks</label></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        // Output data of each row
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $i++ . "</td>";
                            echo "<td>" . $row["Department"] . "</td>";
                            echo "<td>" . $row["Item_Name"] . "</td>";
                            echo "<td>" . $row["Problem_Description"] . "</td>";
                            echo "<td>" . $row["Quantity"] . "</td>";
                            echo "<td>" . $row["HODStatus"] . "</td>";
                            echo "<td>" . $row["PrincipalStatus"] . "</td>";
                            echo "<td>" . $row["ICTDeanStatus"] . "</td>";
                            echo "<td>" . $row["HWEngineerStatus"] . "</td>";
                            echo "<td>" . $row["HWEng_Remarks"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No data found</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </form>
    </section>
</body>

</html>