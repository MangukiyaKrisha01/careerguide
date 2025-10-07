<?php
// Database connection settings
$servername = "localhost";   // Change if using an external host
$username = "root";          // Default XAMPP/WAMP username
$password = "";              // Default is blank
$dbname = "careerguide";     // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Collect form data safely
$fullname = $_POST['fullname'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$age = $_POST['age'] ?? '';
$counselor = $_POST['counselor'] ?? '';
$service = $_POST['service'] ?? '';
$city = $_POST['City'] ?? '';
$date = $_POST['date'] ?? '';

// Prepare SQL query
$sql = "INSERT INTO counselling_registrations (fullname, email, phone, age, counselor, service, city, date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare statement to prevent SQL injection
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssissss", $fullname, $email, $phone, $age, $counselor, $service, $city, $date);

// Execute query
if ($stmt->execute()) {
    echo "
    <script>
        alert('Registration Successful!');
        window.location.href='index.htm';
    </script>
    ";
} else {
    echo "Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
