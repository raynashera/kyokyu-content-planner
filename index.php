<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

$conn = getConnectionToDatabase();

// Ringkasan jumlah konten per status
$counts = ['Draft' => 0, 'Scheduled' => 0, 'Posted' => 0];
$result = $conn->query('SELECT status, COUNT(*) AS total FROM content GROUP BY status');
while ($row = $result->fetch_assoc()) {
    if (isset($counts[$row['status']])) {
        $counts[$row['status']] = (int) $row['total'];
    }
}
$totalContent = array_sum($counts);

// Data kalender
$events = [];
$statusColors = ['Draft' => '#64748b', 'Scheduled' => '#d97706', 'Posted' => '#16a34a'];
$result = $conn->query('SELECT id, title, platform, publish_date, status, priority_level FROM content');
while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id'            => $row['id'],
        'title'         => $row['title'],
        'start'         => $row['publish_date'],
        'color'         => $statusColors[$row['status']] ?? '#4f46e5',
        'extendedProps' => [
            'status'   => $row['status'],
            'platform' => $row['platform'],
            'priority' => (int) $row['priority_level'],
        ],
    ];
}

// Lima konten terdekat yang belum lewat tanggalnya
$today = date('Y-m-d');
$stmt = $conn->prepare(
    'SELECT id, title, platform, status, publish_date FROM content
     WHERE publish_date >= ? ORDER BY publish_date ASC LIMIT 5'
);
$stmt->bind_param('s', $today);
$stmt->execute();
$upcoming = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Kalender dibuka di bulan konten terdekat; jika tidak ada, di bulan konten terakhir
$initialDate = $upcoming[0]['publish_date'] ?? $today;
if (!$upcoming) {
    $latest = $conn->query('SELECT MAX(publish_date) AS latest FROM content')->fetch_assoc();
    $initialDate = $latest['latest'] ?? $today;
}
$conn->close();

$pageTitle = 'Dashboard';
$pageSubtitle = 'Overview of your content plan';
$activePage = 'index.php';
$useCalendar = true;
require __DIR__ . '/includes/header.php';

$stats = [
    ['label' => 'Total Content', 'value' => $totalContent, 'icon' => 'bi-collection', 'tone' => 'primary', 'link' => 'view.php'],
    ['label' => 'Draft', 'value' => $counts['Draft'], 'icon' => 'bi-pencil-square', 'tone' => 'draft', 'link' => 'filter.php?status=Draft'],
    ['label' => 'Scheduled', 'value' => $counts['Scheduled'], 'icon' => 'bi-clock-history', 'tone' => 'scheduled', 'link' => 'filter.php?status=Scheduled'],
    ['label' => 'Posted', 'value' => $counts['Posted'], 'icon' => 'bi-check2-circle', 'tone' => 'posted', 'link' => 'filter.php?status=Posted'],
];
?>
<div class="row g-3 mb-4">
    <?php foreach ($stats as $stat) : ?>
        <div class="col-6 col-xl-3">
            <a href="<?= e($stat['link']) ?>" class="stat-card tone-<?= e($stat['tone']) ?>">
                <span class="stat-icon"><i class="bi <?= e($stat['icon']) ?>"></i></span>
                <span>
                    <span class="stat-value"><?= e($stat['value']) ?></span>
                    <span class="stat-label"><?= e($stat['label']) ?></span>
                </span>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <section class="card-panel">
            <div class="panel-header">
                <h2 class="panel-title"><i class="bi bi-calendar3"></i> Content Calendar</h2>
                <div class="legend">
                    <span><i class="dot status-draft"></i>Draft</span>
                    <span><i class="dot status-scheduled"></i>Scheduled</span>
                    <span><i class="dot status-posted"></i>Posted</span>
                </div>
            </div>
            <div id="calendar"></div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card-panel h-100">
            <div class="panel-header">
                <h2 class="panel-title"><i class="bi bi-lightning-charge"></i> Upcoming</h2>
                <a href="view.php" class="panel-link">View all</a>
            </div>
            <?php if (!$upcoming) : ?>
                <div class="empty-state compact">
                    <i class="bi bi-calendar-x"></i>
                    <p>Nothing scheduled ahead yet.</p>
                    <a href="add.php" class="btn btn-sm btn-primary">Plan content</a>
                </div>
            <?php else : ?>
                <ul class="upcoming-list">
                    <?php foreach ($upcoming as $item) : ?>
                        <li>
                            <a href="edit.php?id=<?= e($item['id']) ?>">
                                <span class="date-chip">
                                    <span><?= e(date('M', strtotime($item['publish_date']))) ?></span>
                                    <strong><?= e(date('j', strtotime($item['publish_date']))) ?></strong>
                                </span>
                                <span class="upcoming-body">
                                    <span class="upcoming-title"><?= e($item['title']) ?></span>
                                    <span class="upcoming-meta"><?= e($item['platform']) ?></span>
                                </span>
                                <span class="status-pill <?= statusClass($item['status']) ?>"><?= e($item['status']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>

<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Content Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 class="detail-title" id="modalTitle"></h6>
                <dl class="detail-list">
                    <dt>Platform</dt><dd id="modalPlatform"></dd>
                    <dt>Status</dt><dd><span id="modalStatus" class="status-pill"></span></dd>
                    <dt>Publish date</dt><dd id="modalDate"></dd>
                    <dt>Priority</dt><dd id="modalPriority"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <a id="editLink" class="btn btn-primary" href="#"><i class="bi bi-pencil me-1"></i>Edit</a>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const statusClass = { Draft: 'status-draft', Scheduled: 'status-scheduled', Posted: 'status-posted' };
        const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
            // Di layar kecil, tampilan daftar lebih mudah dibaca daripada grid bulan
            initialView: window.innerWidth < 768 ? 'listMonth' : 'dayGridMonth',
            initialDate: <?= json_encode($initialDate) ?>,
            height: 'auto',
            dayMaxEvents: 3,
            displayEventTime: false,
            headerToolbar: { left: 'title', right: 'today prev,next' },
            buttonText: { today: 'Today' },
            events: <?= json_encode($events, JSON_HEX_TAG | JSON_HEX_AMP) ?>,
            eventDidMount: function (info) {
                info.el.setAttribute('title', info.event.title + ' · ' + info.event.extendedProps.platform);
            },
            eventClick: function (info) {
                info.jsEvent.preventDefault();
                const ev = info.event;
                document.getElementById('modalTitle').textContent = ev.title;
                document.getElementById('modalPlatform').textContent = ev.extendedProps.platform;
                document.getElementById('modalDate').textContent = ev.start.toLocaleDateString('en-GB', {
                    day: 'numeric', month: 'long', year: 'numeric'
                });
                document.getElementById('modalPriority').textContent = 'P' + ev.extendedProps.priority;
                const statusEl = document.getElementById('modalStatus');
                statusEl.textContent = ev.extendedProps.status;
                statusEl.className = 'status-pill ' + (statusClass[ev.extendedProps.status] || '');
                document.getElementById('editLink').href = 'edit.php?id=' + encodeURIComponent(ev.id);
                bootstrap.Modal.getOrCreateInstance(document.getElementById('eventModal')).show();
            }
        });
        calendar.render();
    });
</script>
<?php
$pageScript = ob_get_clean();
require __DIR__ . '/includes/footer.php';
