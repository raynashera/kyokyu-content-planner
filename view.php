<?php include('db_connect.php'); ?>
<?php $conn = getConnectionToDatabase(); ?>
<?php
$order = isset($_GET['order']) ? $_GET['order'] : 'publish_date';
$order = in_array($order, ['publish_date', 'priority_level']) ? $order : 'publish_date';
$orderDirection = $order === 'priority_level' ? 'ASC' : 'ASC';
?>
<!DOCTYPE html>
<html>
<head>
    <title>View All Content</title>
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
    <h2>All Content Entries</h2>

    <!-- Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search Title or Platform">
        </div>
    </div>

    <!-- Order by -->
    <div class="mb-3">
        <span>Order by: </span>
        <a href="view.php?order=publish_date" class="btn btn-sm btn-outline-secondary <?= $order == 'publish_date' ? 'active' : '' ?>">Date</a>
        <a href="view.php?order=priority_level" class="btn btn-sm btn-outline-secondary <?= $order == 'priority_level' ? 'active' : '' ?>">Priority</a>
    </div>

    <!-- Content Table -->
    <table class="table table-bordered" id="contentTable">
        <thead>
            <tr>
                <th>Title</th>
                <th>Platform</th>
                <th>Type</th>
                <th>Status</th>
                <th>Date</th>
                <th>Priority</th>
                <th>Notes</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM content ORDER BY $order $orderDirection";
        $result = $conn->query($sql);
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
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'>✏️ Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-sm btn-danger'>🗑️ Delete</a>
                </td>
            </tr>";
        }
        $conn->close();
        ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
  $(document).ready(function () {
    $('#searchInput, #statusFilter').on('input change', function () {
      const searchVal = $('#searchInput').val().toLowerCase();
      const statusVal = $('#statusFilter').val().toLowerCase();
      $('#contentTable tbody tr').each(function () {
        const title = $(this).find('td:nth-child(1)').text().toLowerCase();
        const platform = $(this).find('td:nth-child(2)').text().toLowerCase();
        const status = $(this).find('td:nth-child(4)').text().toLowerCase();
        const match = (title.includes(searchVal) || platform.includes(searchVal)) &&
                      (statusVal === '' || status.includes(statusVal));
        $(this).toggle(match);
      });
    });
  });
</script>
</body>
</html>
