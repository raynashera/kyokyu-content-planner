<?php include('db_connect.php'); ?>
<?php $conn = getConnectionToDatabase(); ?>
<?php
$platform = isset($_GET['platform']) ? $_GET['platform'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$sql = "SELECT * FROM content WHERE 1=1";
if (!empty($platform)) {
    $platform = $conn->real_escape_string($platform);
    $sql .= " AND platform LIKE '%$platform%'";
}
if (!empty($status)) {
    $status = $conn->real_escape_string($status);
    $sql .= " AND status = '$status'";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Filter Content</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .badge-secondary { background-color: #6c757d; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-success { background-color: #28a745; }
        .table thead th {
            position: sticky;
            top: 0;
            background: white;
            z-index: 1;
        }
    </style>
</head>
<body>
<div class="container">
    <?php include('menu.php'); ?>
    <h2>Filter Content</h2>

    <!-- Filter Form -->
    <form method="get" class="mb-4">
  <div class="form-row align-items-end">
    <div class="col-md-4">
      <label for="platform">Platform</label>
      <input type="text" id="platform" name="platform" class="form-control"
             value="<?= htmlspecialchars($platform) ?>" placeholder="Enter platform...">
    </div>
    <div class="col-md-4">
      <label for="status">Status</label>
      <select id="status" name="status" class="form-control">
        <option value="">-- All --</option>
        <option value="Draft" <?= $status == 'Draft' ? 'selected' : '' ?>>Draft</option>
        <option value="Scheduled" <?= $status == 'Scheduled' ? 'selected' : '' ?>>Scheduled</option>
        <option value="Posted" <?= $status == 'Posted' ? 'selected' : '' ?>>Posted</option>
      </select>
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary btn-block mt-4">🔍 Filter</button>
    </div>
    <div class="col-auto">
      <a href="filter.php" class="btn btn-secondary btn-block mt-4">❌ Clear Filter</a>
    </div>
  </div>
</form>

    

    <!-- Results Table -->
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Title</th>
            <th>Platform</th>
            <th>Type</th>
            <th>Status</th>
            <th>Date</th>
            <th>Priority</th>
            <th>Notes</th>
        </tr>
        </thead>
        <tbody>
        <?php
        while ($row = $result->fetch_assoc()) {
            $statusClass = 'badge-secondary';
            if ($row['status'] === 'Scheduled') $statusClass = 'badge-warning';
            elseif ($row['status'] === 'Posted') $statusClass = 'badge-success';

            echo "<tr>
                <td>{$row['title']}</td>
                <td>{$row['platform']}</td>
                <td>{$row['content_type']}</td>
                <td><span class='badge $statusClass'>{$row['status']}</span></td>
                <td>{$row['publish_date']}</td>
                <td>{$row['priority_level']}</td>
                <td title='" . htmlspecialchars($row['notes']) . "'>" . (strlen($row['notes']) > 30 ? substr($row['notes'], 0, 30) . '...' : $row['notes']) . "</td>
            </tr>";
        }
        $conn->close();
        ?>
        </tbody>
    </table>
</div>
</body>
</html>
