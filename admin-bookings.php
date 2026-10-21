<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    die("Access Denied");
}

$mysqli = require __DIR__ . "/database.php";
?>


<?php
if (isset($_GET["delete"])) {

    $id = $_GET["delete"];

    $mysqli->query("DELETE FROM booking WHERE booking_id=$id");

    header("Location: admin-bookings.php");
    exit;
}
?>



<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {

    $stmt = $mysqli->prepare("
        UPDATE booking 
        SET sname=?, rname=?, scountry=?, rcountry=?, amount=?, status=? 
        WHERE booking_id=?
    ");

    $stmt->bind_param(
        "ssssisi",
        $_POST["sname"],
        $_POST["rname"],
        $_POST["scountry"],
        $_POST["rcountry"],
        $_POST["amount"],
        $_POST["status"],
        $_POST["id"]
    );

    $stmt->execute();

    header("Location: admin-bookings.php");
    exit;
}
?>



<?php
$result = $mysqli->query("SELECT * FROM booking");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://classless.de/classless.css">
    <title>Bookings</title>
</head>
<body>
    <h2>📦 All Bookings</h2>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>User</th>
    <th>Sender</th>
    <th>Receiver</th>
    <th>From</th>
    <th>To</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>


<?php while($row = $result->fetch_assoc()): ?>

<tr>
<form method="post">

<td>
    <?= $row["booking_id"] ?>
    <input type="hidden" name="id" value="<?= $row["booking_id"] ?>">
</td>

<td><?= $row["user_id"] ?></td>

<td><input type="text" name="sname" value="<?= $row["sname"] ?>"></td>
<td><input type="text" name="rname" value="<?= $row["rname"] ?>"></td>

<td><input type="text" name="scountry" value="<?= $row["scountry"] ?>"></td>
<td><input type="text" name="rcountry" value="<?= $row["rcountry"] ?>"></td>

<td><input type="number" name="amount" value="<?= $row["amount"] ?>"></td>

<td>
    <select name="status">
        <option value="booked" <?= $row["status"]=="booked"?"selected":"" ?>>Booked</option>
        <option value="shipped" <?= $row["status"]=="shipped"?"selected":"" ?>>Shipped</option>
        <option value="hub" <?= $row["status"]=="hub"?"selected":"" ?>>Hub</option>
        <option value="delivered" <?= $row["status"]=="delivered"?"selected":"" ?>>Delivered</option>
    </select>
</td>

<td>
    <button type="submit" name="update">Update</button>
    <a href="admin-bookings.php?delete=<?= $row["booking_id"] ?>" onclick="return confirm('Delete booking?')">Delete</a>
</td>

</form>
</tr>

<?php endwhile; ?>

</table>
</body>
</html>