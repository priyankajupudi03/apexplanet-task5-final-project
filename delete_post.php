<?php
include 'db.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Prepared Statement
    $stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: index.php");
        exit();
    } else {
        echo "Delete Failed!";
    }
} else {
    echo "No ID Found!";
}
?>