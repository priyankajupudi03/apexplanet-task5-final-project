<?php
include 'db.php';

if(isset($_POST['submit'])){

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Validation
    if(empty($title) || empty($content)){
        echo "All fields are required!";
    } else {

        // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO posts(title, content) VALUES(?, ?)");
        $stmt->bind_param("ss", $title, $content);

        if($stmt->execute()){
            echo "Post Added Successfully!";
        } else {
            echo "Error adding post!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>
</head>
<body>

<h2>Add New Post</h2>

<form method="POST">
    Title:
    <input type="text" name="title" required><br><br>

    Content:
    <textarea name="content" required></textarea><br><br>

    <input type="submit" name="submit" value="Add Post">
</form>

</body>
</html>