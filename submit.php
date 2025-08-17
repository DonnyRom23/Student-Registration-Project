<?php
require 'db.php';

$id = $_POST['id'];
$first = $_POST['first_name'];
$last = $_POST['last_name'];
$title = $_POST['project_title'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$slot = $_POST['time_slot'];


$check = $conn->prepare("SELECT * FROM registrations WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    
    $stmt = $conn->prepare("UPDATE registrations SET first_name=?, last_name=?, project_title=?, email=?, phone=?, time_slot=? WHERE id=?");
    $stmt->bind_param("ssssssi", $first, $last, $title, $email, $phone, $slot, $id);
    $stmt->execute();
} else {
    
    $stmt = $conn->prepare("INSERT INTO registrations (id, first_name, last_name, project_title, email, phone, time_slot) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $id, $first, $last, $title, $email, $phone, $slot);
    $stmt->execute();
}


$conn->query("UPDATE time_slots SET seats_remaining = seats_remaining - 1 WHERE slot_time = '$slot'");

echo "Registration saved successfully.<br><a href='index.php'>Back to form</a>";
?>
