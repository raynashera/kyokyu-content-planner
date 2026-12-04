<?php include('db_connect.php'); ?>
<?php
$conn = getConnectionToDatabase();
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("DELETE FROM content WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    echo "<script>alert('Content deleted.'); window.location='view.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Content</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <?php include('menu.php'); ?>
    <h2>Delete Confirmation</h2>
    <p>Are you sure you want to delete this content?</p>
    <form method="POST">
        <button type="submit" class="btn btn-danger">Yes, Delete</button>
        <a href="view.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>
