<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $patient_name = mysqli_real_escape_string($conn, $_POST['patient_name']);
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units_requested'];
    $request_date = $_POST['request_date'];

    $sql = "INSERT INTO Requests (patient_name, blood_group, units_requested, request_date)
            VALUES ('$patient_name', '$blood_group', '$units', '$request_date')";

    if (mysqli_query($conn, $sql)) {
        $success = "Blood request submitted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Request</title>
    <link rel="stylesheet" href="add_request.css">
</head>
<body>

<div class="container">
    <h1>Blood Request</h1>

    <?php if (isset($success)) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="form-group">
            <label>Patient Name</label>
            <input type="text" name="patient_name" required>
        </div>

        <div class="form-group">
            <label>Blood Group Needed</label>
            <select name="blood_group" required>
                <option value="">Select Blood Group</option>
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
            <label>Units Required</label>
            <input type="number" name="units_requested" min="1" required>
        </div>

        <div class="form-group">
            <label>Request Date</label>
            <input type="date" name="request_date" value="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <button type="submit" name="submit" class="btn btn-warning">Submit Request</button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </form>
</div>

</body>
</html>

<?php mysqli_close($conn); ?>
