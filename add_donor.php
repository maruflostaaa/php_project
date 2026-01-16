<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['donor_name']);
    $blood_group = $_POST['blood_group'];
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $sql = "INSERT INTO Donors (donor_name, blood_group, contact_number, email, address)
            VALUES ('$name', '$blood_group', '$contact', '$email', '$address')";

    if (mysqli_query($conn, $sql)) {
        $success = "Donor added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Donor</title>
    <link rel="stylesheet" href="add_donor.css">
</head>
<body>

<div class="container">
    <h1>Add New Donor</h1>

    <?php if (isset($success)) { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php } ?>

    <?php if (isset($error)) { ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">
        <div class="form-group">
            <label>Donor Name</label>
            <input type="text" name="donor_name" required>
        </div>

        <div class="form-group">
            <label>Blood Group</label>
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
            <label>Contact Number</label>
            <input type="tel" name="contact" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address"></textarea>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Add Donor</button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </form>
</div>

</body>
</html>

<?php mysqli_close($conn); ?>
