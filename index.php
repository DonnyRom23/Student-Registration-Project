<?php include 'header.php'; ?>

<?php
require 'db.php';
$slots = $conn->query("SELECT * FROM time_slots");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Demo Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Register for Demo</h1>
    <form action="submit.php" method="post">
        <label>Student ID (8 digits):</label>
        <input type="text" name="id" pattern="\d{8}" required><br>

        <label>First Name:</label>
        <input type="text" name="first_name" pattern="[A-Za-z]+" required><br>

        <label>Last Name:</label>
        <input type="text" name="last_name" pattern="[A-Za-z]+" required><br>

        <label>Project Title:</label>
        <input type="text" name="project_title" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Phone (123)-456-7890:</label>
        <input type="text" name="phone" pattern="\d{3}-\d{3}-\d{4}" required><br>

        <label>Time Slot:</label>
        <select name="time_slot" required>
            <?php while($row = $slots->fetch_assoc()): ?>
                <?php if ($row['seats_remaining'] > 0): ?>
                    <option value="<?= $row['slot_time'] ?>">
                        <?= $row['slot_time'] ?> (<?= $row['seats_remaining'] ?> seats remaining)
                    </option>
                <?php endif; ?>
            <?php endwhile; ?>
        </select><br>

        <input type="submit" value="Register">
    </form>
</body>
</html>
