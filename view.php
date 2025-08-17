<?php include 'header.php'; ?>
<?php
require 'db.php';
$result = $conn->query("SELECT * FROM registrations");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Students</title>
</head>
<body>
    <h1>Registered Students</h1>
    <link rel="stylesheet" href="style.css">

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Project Title</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Time Slot</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['first_name']) . " " . htmlspecialchars($row['last_name']) ?></td>
                    <td><?= htmlspecialchars($row['project_title']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['phone']) ?></td>
                    <td><?= htmlspecialchars($row['time_slot']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No students registered yet.</p>
    <?php endif; ?>
</body>
</html>
