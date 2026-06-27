<?php
include 'db.php';

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validation
    if(empty($username) || empty($password)){
        echo "All fields are required!";
    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO users(username,password) VALUES(?, ?)");
        $stmt->bind_param("ss", $username, $hashedPassword);

        if($stmt->execute()){
            echo "Registration Successful!";
        } else {
            echo "Error!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>
<body>

<h2>User Registration</h2>

<form method="POST">
    Username:
    <input type="text" name="username" required><br><br>

    Password:
    <input type="password" name="password" required><br><br>

    <input type="submit" name="register" value="Register">
</form>

<a href="login.php">Login Here</a>

</body>
</html>