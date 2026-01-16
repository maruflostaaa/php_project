<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation Management System</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

<div class="container">
    <h1>🩸 Blood Donation Management System</h1>
    <p class="subtitle">Saving Lives, One Donation at a Time</p>

    <div class="nav-buttons">
        <a href="add_donor.php" class="btn btn-primary">Add New Donor</a>
        <a href="add_donation.php" class="btn btn-success">Record Donation</a>
        <a href="add_request.php" class="btn btn-warning">Blood Request</a>
        <a href="reports.php" class="btn btn-danger">View Reports</a>
    </div>

    <h2 class="section-title">Current Blood Stock</h2>

    <div class="stock-grid">
        <?php
        $stock_query = "SELECT * FROM BloodStock ORDER BY blood_group";
        $stock_result = mysqli_query($conn, $stock_query);

        while ($stock = mysqli_fetch_assoc($stock_result)) {
            echo "<div class='stock-card'>";
            echo "<h3>{$stock['blood_group']}</h3>";
            echo "<p>{$stock['units_available']} Units</p>";
            echo "</div>";
        }
        ?>
    </div>

    <?php
    $shortage_query = "SELECT * FROM BloodShortageReport";
    $shortage_result = mysqli_query($conn, $shortage_query);

    if (mysqli_num_rows($shortage_result) > 0) {
        echo "<div class='shortage-alert'>";
        echo "<h3>⚠️ Blood Groups in Shortage:</h3>";

        while ($shortage = mysqli_fetch_assoc($shortage_result)) {
            echo "<p>{$shortage['blood_group']} - Only {$shortage['units_available']} units available (Need: {$shortage['minimum_threshold']})</p>";
        }

        echo "</div>";
    }
    ?>

    <h2 class="section-title">Recent Blood Requests</h2>

    <table>
        <tr>
            <th>Request ID</th>
            <th>Patient Name</th>
            <th>Blood Group</th>
            <th>Units</th>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php
        $requests_query = "SELECT * FROM Requests ORDER BY request_date DESC LIMIT 5";
        $requests_result = mysqli_query($conn, $requests_query);

        while ($request = mysqli_fetch_assoc($requests_result)) {
            echo "<tr>";
            echo "<td>{$request['request_id']}</td>";
            echo "<td>{$request['patient_name']}</td>";
            echo "<td>{$request['blood_group']}</td>";
            echo "<td>{$request['units_requested']}</td>";
            echo "<td>{$request['request_date']}</td>";
            echo "<td>{$request['status']}</td>";
            echo "</tr>";
        }
        ?>
    </table>
</div>

</body>
</html>

<?php mysqli_close($conn); ?>
