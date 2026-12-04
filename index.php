<?php
include 'db_connect.php';
$conn = getConnectionToDatabase();
$events = [];
$result = $conn->query("SELECT id, title, platform, publish_date, status FROM content");
while ($row = $result->fetch_assoc()) {
    $color = '#007bff';
    if ($row['status'] === 'Scheduled') $color = '#ffc107';
    elseif ($row['status'] === 'Posted') $color = '#28a745';
    elseif ($row['status'] === 'Draft') $color = '#6c757d';

    $events[] = [
        'id' => $row['id'],
        'title' => $row['title'] . ' (' . $row['platform'] . ')',
        'start' => $row['publish_date'],
        'color' => $color,
        'extendedProps' => [
            'status' => $row['status'],
            'platform' => $row['platform']
        ],
        'tooltip' => 'Click here for details'
    ];
}
$conn->close();
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Content Planner</title>
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.css' rel='stylesheet' />
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js'></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
      #calendar {
        max-width: 100%;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 8px rgba(0,0,0,0.05);
      }
      .fc-event {
        cursor: pointer;
      }
    </style>
</head>
<body>
<div class="container mt-4">
    <?php include('menu.php'); ?>
    <div class="text-center p-4 bg-white rounded shadow">
        <h1 class="display-4 mb-3">KyoKyu Content Planner</h1>
        <hr class="my-4">
        <div class="row mt-4">
            <div class="col-md-4 mb-3">
                <a href="add.php" class="btn btn-primary btn-lg btn-block">➕ Add New Content</a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="view.php" class="btn btn-success btn-lg btn-block">📂 View All Entries</a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="filter.php" class="btn btn-warning btn-lg btn-block">🔍 Filter Content</a>
            </div>
        </div>
    </div>
    <div class="mt-5 bg-white rounded shadow p-4">
        <h3 class="mb-4">📅 Content Calendar</h3>
        <div id='calendar'></div>
    </div>
</div>

<div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="eventModalLabel">Content Details</h6>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><strong>📝 Title:</strong> <span id="modalTitle"></span></p>
        <p><strong>📱 Platform:</strong> <span id="modalPlatform"></span></p>
        <p><strong>🚦 Status:</strong> <span id="modalStatus" class="badge"></span></p>
        <p><strong>📅 Publish Date:</strong> <span id="modalDate"></span></p>
      </div>
      <div class="modal-footer">
        <a id="editLink" class="btn btn-primary" href="#">Edit Content</a>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      height: 'auto',
      buttonText: {
        today: 'Today'
      },
      events: <?= json_encode($events) ?>,
      eventDidMount: function(info) {
        info.el.setAttribute('title', 'Click here for details');
      },
      eventClick: function(info) {
        info.jsEvent.preventDefault();
        const event = info.event;

        document.getElementById('modalTitle').textContent = event.title;
        document.getElementById('modalPlatform').textContent = event.extendedProps.platform;
        document.getElementById('modalDate').textContent = event.startStr;

        const statusEl = document.getElementById('modalStatus');
        statusEl.textContent = event.extendedProps.status;
        statusEl.className = 'badge';

        switch (event.extendedProps.status) {
          case 'Draft': statusEl.classList.add('badge-secondary'); break;
          case 'Scheduled': statusEl.classList.add('badge-warning'); break;
          case 'Posted': statusEl.classList.add('badge-success'); break;
        }

        document.getElementById('editLink').href = 'edit.php?id=' + event.id;
        $('#eventModal').modal('show');
      }
    });

    calendar.render();
  });
</script>
</body>
</html>