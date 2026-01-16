<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $donor_id = $_POST['donor_id'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $donation_date = $_POST['donation_date'];

    $sql = "INSERT INTO Donations (donor_id, blood_group, units, donation_date)
            VALUES ('$donor_id', '$blood_group', '$units', '$donation_date')";

    if (mysqli_query($conn, $sql)) {
        $success = "Donation recorded successfully. Stock updated automatically.";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

$donors_query = "SELECT donor_id, donor_name, blood_group FROM Donors ORDER BY donor_name";
$donors_result = mysqli_query($conn, $donors_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Record Blood Donation</title>
    <link rel="stylesheet" href="add_donation.css">
</head>

<body>

    <div class="container">
        <h1>Record Blood Donation</h1>

        <?php if (isset($success)) { ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <?php if (isset($error)) { ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
            <div class="form-group">
                <label>Select Donor</label>
                <select name="donor_id" required>
                    <option value="">-- Select Donor --</option>
                    <?php while ($donor = mysqli_fetch_assoc($donors_result)) { ?>
                        <option value="<?php echo $donor['donor_id']; ?>">
                            <?php echo $donor['donor_name'] . " (" . $donor['blood_group'] . ")"; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group" required>
                    <option value="">-- Select Blood Group --</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>
                </select>
            </div>

            <div class="form-group">
                <label>Units (Pints)</label>
                <input type="number" name="units" min="1" value="1" required>
            </div>

            <div class="form-group">
                <label>Donation Date</label>
                <input type="date" name="donation_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-actions">
                <button type="submit" name="submit" class="btn btn-success">
                    Record Donation
                </button>
                <a href="index.php" class="btn btn-secondary">
                    Back to Home
                </a>
            </div>
        </form>
    </div>

</body>

</html>

<?php mysqli_close($conn); ?>