<?php include('db_connect.php'); ?>
<?php
$conn = getConnectionToDatabase();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO content (title, platform, content_type, status, publish_date, priority_level, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssis", $_POST['title'], $_POST['platform'], $_POST['content_type'], $_POST['status'], $_POST['publish_date'], $_POST['priority_level'], $_POST['notes']);
    $stmt->execute();
    echo "<div class='alert alert-success mt-3'>Content added successfully!</div>";
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add New Content</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <?php include('menu.php'); ?>
    <h2>Add New Content</h2>
    <form id="contentForm" method="POST" action="add.php" onsubmit="return validateForm();">
        <div class="form-group"><label>Title</label><input type="text" class="form-control" name="title" required></div>
        <div class="form-group"><label>Platform</label><input type="text" class="form-control" name="platform" required></div>
        <div class="form-group"><label>Content Type</label><input type="text" class="form-control" name="content_type" required></div>
        <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status" required>
                <option>Draft</option>
                <option>Scheduled</option>
                <option>Posted</option>
            </select>
        </div>
        <div class="form-group"><label>Publish Date</label><input type="date" class="form-control" name="publish_date" required></div>
        <div class="form-group"><label>Priority Level (1-5)</label><input type="number" name="priority_level" class="form-control" min="1" max="5" required></div>
        <div class="form-group"><label>Notes</label><textarea class="form-control" name="notes"></textarea></div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
<script>
function validateForm() {
    return confirm('Are you sure you want to add this content?');
}
</script>
</body>
</html>
