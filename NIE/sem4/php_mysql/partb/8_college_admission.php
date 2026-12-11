<!-- own code -->


<?php
$conn = new mysqli("localhost", "root", "", "college");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS admission (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(15),
    gender VARCHAR(10),
    course VARCHAR(50),
    address TEXT
)";

if (!$conn->query($sql)) {
    die("Table creation failed: " . $conn->error);
}

$message = "";

if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $course = $_POST['course'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO admission (name, email, phone, gender, course, address) VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("ssssss", $name, $email, $phone, $gender, $course, $address);

    if ($stmt->execute()) {
        $message = "Admission form submitted successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>College Admission Form</title>
</head>
<body>

<h2>College Admission Form</h2>

<form method="POST" action="">

    Name:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Phone:
    <input type="text" name="phone" required>
    <br><br>

    Gender:
    <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female
    <input type="radio" name="gender" value="Other"> Other
    <br><br>

    Course:
    <select name="course" required>
        <option value="">Select Course</option>
        <option value="BCA">BCA</option>
        <option value="BBA">BBA</option>
        <option value="BCom">BCom</option>
        <option value="BSc">BSc</option>
        <option value="BA">BA</option>
    </select>
    <br><br>

    Address:
    <textarea name="address" required></textarea>
    <br><br>

    <input type="submit" name="submit" value="Submit">

</form>

<h3>
    <?php echo htmlspecialchars($message); ?>
</h3>

</body>
</html>

<?php
$conn->close();
?>
