<?php
include 'connect.php';

$student = $_POST['student'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$institution = $_POST['institution'];
$idea_title = $_POST['idea_title'];
$idea_description = $_POST['idea_description'];


//CHECK FOR DUPLICATE
$check = $conn->prepare("SELECT student_number, email FROM applicants WHERE student_number = ? OR email = ?");
$check->bind_param("ss", $student, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if ($row['student_number'] == $student) {
        header("Location: index.html?error=student");
    } elseif ($row['email'] == $email) {
        header("Location: index.html?error=email");
    }
    exit();
}

// if no duplicates INSERT (SECURE)
$stmt = $conn->prepare("INSERT INTO applicants (student_number, full_name, email, phone_number,institution, idea_title, idea_description) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $student, $name, $email,$phone, $institution, $idea_title, $idea_description);

if ($stmt->execute()) {
    header("Location: index.html?success=1");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();
?>