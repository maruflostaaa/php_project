<?php
include 'config.php';

if (isset($_POST['update_status'])) {
    $request_id = $_POST['request_id'];
    $status = $_POST['status'];

    $update_sql = "UPDATE Requests SET status = '$status' WHERE request_id = $request_id";
    if (mysqli_query($conn, $update_sql)) {
        $success = "Request status updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reports & Management</title>
    <link rel="stylesheet" href="reports.css">
</head>

<body>

    <div class="container">
        <h1>Reports & Request Management</h1>

        <?php if (isset($success)) { ?>
            <div class="alert"><?php echo $success; ?></div>
        <?php } ?>

        <h2>⚠️ Blood Shortage Report</h2>
        <table>
            <tr>
                <th>Blood Group</th>
                <th>Available Units</th>
                <th>Minimum Threshold</th>
                <th>Shortage</th>
                <th>Status</th>
            </tr>
            <?php
            $shortage_query = "SELECT * FROM BloodShortageReport";
            $shortage_result = mysqli_query($conn, $shortage_query);

            if (mysqli_num_rows($shortage_result) > 0) {
                while ($row = mysqli_fetch_assoc($shortage_result)) {
                    $status_class = strtolower($row['stock_status']);
                    echo "<tr>";
                    echo "<td><strong>{$row['blood_group']}</strong></td>";
                    echo "<td>{$row['units_available']}</td>";
                    echo "<td>{$row['minimum_threshold']}</td>";
                    echo "<td>{$row['shortage_units']} units</td>";
                    echo "<td class='{$status_class}'>{$row['stock_status']}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='sufficient center'>All blood groups are sufficiently stocked! ✓</td></tr>";
            }
            ?>
        </table>

        <h2>📊 Complete Blood Stock</h2>
        <table>
            <tr>
                <th>Blood Group</th>
                <th>Units Available</th>
                <th>Minimum Threshold</th>
                <th>Last Updated</th>
            </tr>
            <?php
            $stock_query = "SELECT * FROM BloodStock ORDER BY blood_group";
            $stock_result = mysqli_query($conn, $stock_query);

            while ($stock = mysqli_fetch_assoc($stock_result)) {
                echo "<tr>";
                echo "<td><strong>{$stock['blood_group']}</strong></td>";
                echo "<td>{$stock['units_available']}</td>";
                echo "<td>{$stock['minimum_threshold']}</td>";
                echo "<td>" . date('M d, Y H:i', strtotime($stock['last_updated'])) . "</td>";
                echo "</tr>";
            }
            ?>
        </table>

        <h2>📋 Manage Blood Requests</h2>
        <table>
            <tr>
                <th>Request ID</th>
                <th>Patient Name</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $requests_query = "SELECT * FROM Requests ORDER BY 
        CASE 
            WHEN status = 'Pending' THEN 1
            WHEN status = 'Fulfilled' THEN 2
            ELSE 3
        END,
        request_date DESC";

            $requests_result = mysqli_query($conn, $requests_query);

            while ($request = mysqli_fetch_assoc($requests_result)) {
                echo "<tr>";
                echo "<td>{$request['request_id']}</td>";
                echo "<td>{$request['patient_name']}</td>";
                echo "<td><strong>{$request['blood_group']}</strong></td>";
                echo "<td>{$request['units_requested']}</td>";
                echo "<td>" . date('M d, Y', strtotime($request['request_date'])) . "</td>";
                echo "<td>{$request['status']}</td>";
                echo "<td>";

                if ($request['status'] === 'Pending') {
                    echo "<form method='POST' class='inline-form'>";
                    echo "<input type='hidden' name='request_id' value='{$request['request_id']}'>";
                    echo "<select name='status'>";
                    echo "<option value='Fulfilled'>Fulfill</option>";
                    echo "<option value='Rejected'>Reject</option>";
                    echo "</select>";
                    echo "<button type='submit' name='update_status' class='btn btn-success'>Update</button>";
                    echo "</form>";
                } else {
                    echo "<span class='muted'>Completed</span>";
                }

                echo "</td>";
                echo "</tr>";
            }
            ?>
        </table>

        <h2>👥 Donor History</h2>
        <table>
            <tr>
                <th>Donor ID</th>
                <th>Name</th>
                <th>Blood Group</th>
                <th>Contact</th>
                <th>Total Donations</th>
                <th>Last Donation</th>
            </tr>
            <?php
            $donor_query = "SELECT * FROM DonorHistory ORDER BY total_donations DESC";
            $donor_result = mysqli_query($conn, $donor_query);

            while ($donor = mysqli_fetch_assoc($donor_result)) {
                echo "<tr>";
                echo "<td>{$donor['donor_id']}</td>";
                echo "<td>{$donor['donor_name']}</td>";
                echo "<td><strong>{$donor['blood_group']}</strong></td>";
                echo "<td>{$donor['contact_number']}</td>";
                echo "<td>{$donor['total_donations']}</td>";
                echo "<td>" . ($donor['last_donation_date']
                    ? date('M d, Y', strtotime($donor['last_donation_date']))
                    : 'Never') . "</td>";
                echo "</tr>";
            }
            ?>
        </table>

        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </div>

</body>

</html>

<?php mysqli_close($conn); ?>