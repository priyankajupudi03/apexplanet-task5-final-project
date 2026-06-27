<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(!isset($_GET['id'])){
    die("No ID Found");
}

$id = $_GET['id'];

// Prepared Statement for SELECT
$stmt = $conn->prepare("SELECT * FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Post Not Found");
}

$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Validation
    if(empty($title) || empty($content)){
        echo "All fields are required!";
    } else {

        // Prepared Statement for UPDATE
        $stmt = $conn->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $content, $id);

        if($stmt->execute()){
            header("Location: index.php");
            exit();
        } else {
            echo "Update Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>

<h2>Edit Post</h2>

<form method="POST">
    Title:
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($row['title']); ?>" required>
    <br><br>

    Content:
    <textarea name="content" required><?php echo htmlspecialchars($row['content']); ?></textarea>
    <br><br>

    <input type="submit" name="update" value="Update Post">
</form>

</body>
</html>