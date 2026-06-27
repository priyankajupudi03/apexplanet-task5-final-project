<?php
session_start();
include 'db.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

if($search != ""){
    $stmt = $conn->prepare("SELECT * FROM posts WHERE title LIKE ? OR content LIKE ? LIMIT ?, ?");
    $searchTerm = "%".$search."%";
    $stmt->bind_param("ssii", $searchTerm, $searchTerm, $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM posts WHERE title LIKE ? OR content LIKE ?");
    $countStmt->bind_param("ss", $searchTerm, $searchTerm);
    $countStmt->execute();
    $countResult = $countStmt->get_result();
} else {
    $stmt = $conn->prepare("SELECT * FROM posts LIMIT ?, ?");
    $stmt->bind_param("ii", $start, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $countResult = $conn->query("SELECT COUNT(*) AS total FROM posts");
}

$countRow = $countResult->fetch_assoc();
$totalPages = ceil($countRow['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <h1 class="text-center mb-4">Blog Posts</h1>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="add_post.php" class="btn btn-success">
            Add New Post
        </a>

        <form method="GET" class="d-flex">
            <input type="text"
                   name="search"
                   class="form-control me-2"
                   placeholder="Search Posts"
                   value="<?php echo htmlspecialchars($search); ?>">

            <button class="btn btn-primary" type="submit">
                Search
            </button>
        </form>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>

    <?php while($row = $result->fetch_assoc()) { ?>

        <div class="card mb-3">
            <div class="card-body">

                <h4><?php echo htmlspecialchars($row['title']); ?></h4>

                <p><?php echo htmlspecialchars($row['content']); ?></p>

                <a href="edit_post.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-warning btn-sm">
                   Edit
                </a>

                <a href="delete_post.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this post?');">
                   Delete
                </a>

            </div>
        </div>

    <?php } ?>

    <div class="mt-3">

        <?php
        for($i = 1; $i <= $totalPages; $i++){
            echo "<a class='btn btn-outline-primary me-1' href='?page=".$i."&search=".$search."'>".$i."</a>";
        }
        ?>

    </div>

</div>

</body>
</html>