<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

$formData = [
    'title'          => '',
    'platform'       => '',
    'content_type'   => '',
    'status'         => 'Draft',
    'publish_date'   => date('Y-m-d'),
    'priority_level' => '',
    'notes'          => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateContent($_POST);

    if (!$errors) {
        $conn = getConnectionToDatabase();
        $stmt = $conn->prepare(
            'INSERT INTO content (title, platform, content_type, status, publish_date, priority_level, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'sssssis',
            $formData['title'],
            $formData['platform'],
            $formData['content_type'],
            $formData['status'],
            $formData['publish_date'],
            $formData['priority_level'],
            $formData['notes']
        );
        $stmt->execute();
        $stmt->close();
        $conn->close();

        redirectWithFlash('view.php', 'Content "' . $formData['title'] . '" added.');
    }
}

$pageTitle = 'Add Content';
$pageSubtitle = 'Plan a new piece of content';
$activePage = 'add.php';
$formAction = 'add.php';
$submitLabel = 'Save content';
$confirmBeforeSubmit = true;

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/content_form.php';
require __DIR__ . '/includes/footer.php';
