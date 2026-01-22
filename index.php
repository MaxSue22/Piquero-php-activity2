<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple PHP Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    $gender = $_POST["gender"] ?? "";
    $course = $_POST["course"];
    $contact = $_POST["contact"];
    $address = $_POST["address"];

    if (
        empty($name) || empty($email) || empty($age) ||
        empty($gender) || empty($course) ||
        empty($contact) || empty($address)
    ) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($age <= 0) {
        $error = "Age must be a positive number.";
    } elseif (!ctype_digit($contact)) {
        $error = "Contact number must contain digits only.";
    } else {
        echo "<h2>Form Submitted</h2>";
        echo "<hr>";
        echo "Full Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email) . "<br>";
        echo "Age: " . htmlspecialchars($age) . "<br>";
        echo "Gender: " . htmlspecialchars($gender) . "<br>";
        echo "Course: " . htmlspecialchars($course) . "<br>";
        echo "Contact Number: " . htmlspecialchars($contact) . "<br>";
        echo "Address: " . htmlspecialchars($address) . "<br>";
        echo "<hr>";
    }

    if ($error != "") {
        echo "<p class='error'>$error</p>";
    }
}
?>

<h2>Student Information Form</h2>

<form method="post" action="">
    <input type="text" name="name" placeholder="Full Name" required><br><br>

    <input type="email" name="email" placeholder="Email Address" required><br><br>

    <input type="number" name="age" placeholder="Age" required><br><br>

    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    <select name="course" required>
        <option value="">Select Course</option>
        <option value="BSIT">BSIT</option>
        <option value="BSE">BSE</option>
        <option value="BSBA">BSBA</option>
    </select><br><br>

    <input type="text" name="contact" placeholder="Contact Number" required><br><br>

    <textarea name="address" placeholder="Address" required></textarea><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
