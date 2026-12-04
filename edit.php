<?php

require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

$id = requireIdFromQuery();
$conn = getConnectionToDatabase();

$content = findContent($conn, $id);
if ($content === null) {
    $conn->close();
    redirectWithFlash('view.php', 'Content not found.', 'danger');
}

$formData = $content;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$formData, $errors] = validateContent($_POST);

    if (!$errors) {
        $stmt = $conn->prepare(
            'UPDATE content
             SET title = ?, platform = ?, content_type = ?, status = ?, publish_date = ?,
                 priority_level = ?, notes = ?
             WHERE id = ?'
        );
        $stmt->bind_param(
            'sssssisi',
            $formData['title'],
            $formData['platform'],
            $formData['content_type'],
            $formData['status'],
            $formData['publish_date'],
            $formData['priority_level'],
            $formData['notes'],
            $id
        );
        $stmt->execute();
        $stmt->close();
        $conn->close();

        redirectWithFlash('view.php', 'Content "' . $formData['title'] . '" updated.');
    }
}
$conn->close();

$pageTitle = 'Edit Content';
$pageSubtitle = $content['title'];
$activePage = 'view.php';
$formAction = 'edit.php?id=' . $id;
$submitLabel = 'Save changes';
$confirmBeforeSubmit = false;

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/content_form.php';
require __DIR__ . '/includes/footer.php';
