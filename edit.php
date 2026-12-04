<?php include('db_connect.php'); ?>
<?php
$conn = getConnectionToDatabase();
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE content SET title=?, platform=?, content_type=?, status=?, publish_date=?, priority_level=?, notes=? WHERE id=?");
    $stmt->bind_param("sssssisi", $_POST['title'], $_POST['platform'], $_POST['content_type'], $_POST['status'], $_POST['publish_date'], $_POST['priority_level'], $_POST['notes'], $id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Content updated successfully!');window.location='view.php';</script>";
    $conn->close();
    exit;
}

$stmt = $conn->prepare("SELECT * FROM content WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$content = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Content</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <?php include('menu.php'); ?>
    <h2>Edit Content</h2>
    <form method="POST">
        <div class="form-group"><label>Title</label><input type="text" class="form-control" name="title" value="<?= $content['title'] ?>" required></div>
        <div class="form-group"><label>Platform</label><input type="text" class="form-control" name="platform" value="<?= $content['platform'] ?>" required></div>
        <div class="form-group"><label>Content Type</label><input type="text" class="form-control" name="content_type" value="<?= $content['content_type'] ?>" required></div>
        <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status">
                <option <?= $content['status'] === 'Draft' ? 'selected' : '' ?>>Draft</option>
                <option <?= $content['status'] === 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
                <option <?= $content['status'] === 'Posted' ? 'selected' : '' ?>>Posted</option>
            </select>
        </div>
        <div class="form-group"><label>Publish Date</label><input type="date" class="form-control" name="publish_date" value="<?= $content['publish_date'] ?>" required></div>
        <div class="form-group"><label>Priority Level</label><input type="number" class="form-control" name="priority_level" value="<?= $content['priority_level'] ?>" required></div>
        <div class="form-group"><label>Notes</label><textarea class="form-control" name="notes"><?= $content['notes'] ?></textarea></div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
</body>
</html>
