
<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

requireLogin();

$userId = currentUserId();

$taskError = '';
$taskValues = [
    'title' => '',
    'description' => '',
    'category_id' => '',
    'status_id' => '',
    'priority' => 'Medium',
    'due_date' => ''
];

$editingTask = null;

// Check whether a date is a real YYYY-MM-DD date.
function isValidTaskDate($date) {
    if ($date === '') {
        return true;
    }

    $parsedDate = DateTime::createFromFormat('!Y-m-d', $date);
    $errors = DateTime::getLastErrors();

    return $parsedDate !== false
        && ($errors === false || (
            $errors['warning_count'] === 0 &&
            $errors['error_count'] === 0
        ))
        && $parsedDate->format('Y-m-d') === $date
        && (int) substr($date, 0, 4) >= 1000;
}

// Handle submitted forms.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrfToken();

    $action = $_POST['action'] ?? '';

    // Create or update a task.
    if ($action === 'create' || $action === 'update') {

        $taskValues = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'category_id' => $_POST['category_id'] ?? '',
            'status_id' => $_POST['status_id'] ?? '',
            'priority' => $_POST['priority'] ?? 'Medium',
            'due_date' => $_POST['due_date'] ?? ''
        ];

        $title = $taskValues['title'];
        $description = $taskValues['description'];
        $categoryId = filter_var(
            $taskValues['category_id'],
            FILTER_VALIDATE_INT
        );
        $statusId = filter_var(
            $taskValues['status_id'],
            FILTER_VALIDATE_INT
        );
        $priority = $taskValues['priority'];
        $dueDate = $taskValues['due_date'];

        if ($title === '' || mb_strlen($title) > 150) {
            $taskError = 'Task title is required and must not exceed 150 characters.';
        } elseif (strlen($description) > 65535) {
            $taskError = 'Description is too long.';
        } elseif (!$categoryId || $categoryId < 1) {
            $taskError = 'Please select a valid category.';
        } elseif (!$statusId || $statusId < 1) {
            $taskError = 'Please select a valid status.';
        } elseif (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
            $taskError = 'Please select a valid priority.';
        } elseif (!isValidTaskDate($dueDate)) {
            $taskError = 'Please enter a valid due date.';
        }

        // Confirm that the selected category belongs to this user.
        if ($taskError === '') {
            $checkCategory = $pdo->prepare(
                "SELECT id FROM categories
                 WHERE id = ? AND user_id = ?"
            );
            $checkCategory->execute([$categoryId, $userId]);

            if (!$checkCategory->fetch()) {
                $taskError = 'The selected category is not valid.';
            }
        }

        // Confirm that the selected status belongs to this user.
        if ($taskError === '') {
            $checkStatus = $pdo->prepare(
                "SELECT id FROM statuses
                 WHERE id = ? AND user_id = ?"
            );
            $checkStatus->execute([$statusId, $userId]);

            if (!$checkStatus->fetch()) {
                $taskError = 'The selected status is not valid.';
            }
        }

        if ($taskError === '') {
            try {
                if ($action === 'create') {

                    $stmt = $pdo->prepare(
                        "INSERT INTO tasks
                        (user_id, category_id, status_id, title,
                         description, priority, due_date)
                        VALUES (?, ?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->execute([
                        $userId,
                        $categoryId,
                        $statusId,
                        $title,
                        $description !== '' ? $description : null,
                        $priority,
                        $dueDate !== '' ? $dueDate : null
                    ]);

                } else {

                    $taskId = filter_var(
                        $_POST['task_id'] ?? '',
                        FILTER_VALIDATE_INT
                    );

                    if (!$taskId || $taskId < 1) {
                        $taskError = 'Invalid task.';
                    } else {
                        $stmt = $pdo->prepare(
                            "UPDATE tasks
                             SET category_id = ?,
                                 status_id = ?,
                                 title = ?,
                                 description = ?,
                                 priority = ?,
                                 due_date = ?
                             WHERE id = ? AND user_id = ?"
                        );

                        $stmt->execute([
                            $categoryId,
                            $statusId,
                            $title,
                            $description !== '' ? $description : null,
                            $priority,
                            $dueDate !== '' ? $dueDate : null,
                            $taskId,
                            $userId
                        ]);

                        if ($stmt->rowCount() === 0) {
                            $checkTask = $pdo->prepare(
                                "SELECT id FROM tasks
                                 WHERE id = ? AND user_id = ?"
                            );
                            $checkTask->execute([$taskId, $userId]);

                            if (!$checkTask->fetch()) {
                                $taskError = 'Task not found.';
                            }
                        }
                    }
                }

                if ($taskError === '') {
                    header('Location: tasks.php', true, 303);
                    exit;
                }

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $taskError = 'Could not save the task. Please check your selections and try again.';
            }
        }
    }

    // Change task status.
    elseif ($action === 'change_status') {

        $taskId = filter_var($_POST['task_id'] ?? '', FILTER_VALIDATE_INT);
        $statusId = filter_var($_POST['status_id'] ?? '', FILTER_VALIDATE_INT);

        if (!$taskId || $taskId < 1 || !$statusId || $statusId < 1) {
            $taskError = 'Invalid task or status.';
        } else {
            $checkStatus = $pdo->prepare(
                "SELECT id FROM statuses
                 WHERE id = ? AND user_id = ?"
            );
            $checkStatus->execute([$statusId, $userId]);

            $checkTask = $pdo->prepare(
                "SELECT id FROM tasks
                 WHERE id = ? AND user_id = ?"
            );
            $checkTask->execute([$taskId, $userId]);

            if (!$checkStatus->fetch() || !$checkTask->fetch()) {
                $taskError = 'Task or status not found.';
            } else {
                $stmt = $pdo->prepare(
                    "UPDATE tasks SET status_id = ?
                     WHERE id = ? AND user_id = ?"
                );
                $stmt->execute([$statusId, $taskId, $userId]);

                header('Location: tasks.php', true, 303);
                exit;
            }
        }
    }

    // Delete a task.
    elseif ($action === 'delete') {

        $taskId = filter_var($_POST['task_id'] ?? '', FILTER_VALIDATE_INT);

        if (!$taskId || $taskId < 1) {
            $taskError = 'Invalid task.';
        } else {
            $stmt = $pdo->prepare(
                "DELETE FROM tasks
                 WHERE id = ? AND user_id = ?"
            );
            $stmt->execute([$taskId, $userId]);

            if ($stmt->rowCount() > 0) {
                header('Location: tasks.php', true, 303);
                exit;
            }

            $taskError = 'Task not found.';
        }
    }
}

// Load categories for the current user.
$stmt = $pdo->prepare(
    "SELECT id, name FROM categories
     WHERE user_id = ?
     ORDER BY name"
);
$stmt->execute([$userId]);
$categories = $stmt->fetchAll();

// Load statuses for the current user.
$stmt = $pdo->prepare(
    "SELECT id, name FROM statuses
     WHERE user_id = ?
     ORDER BY id"
);
$stmt->execute([$userId]);
$statuses = $stmt->fetchAll();

// Load task selected for editing.
if (isset($_GET['edit'])) {

    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);

    if ($editId && $editId > 0) {
        $stmt = $pdo->prepare(
            "SELECT * FROM tasks
             WHERE id = ? AND user_id = ?"
        );
        $stmt->execute([$editId, $userId]);
        $editingTask = $stmt->fetch();

        if ($editingTask) {
            $taskValues = [
                'title' => $editingTask['title'],
                'description' => $editingTask['description'] ?? '',
                'category_id' => $editingTask['category_id'],
                'status_id' => $editingTask['status_id'],
                'priority' => $editingTask['priority'],
                'due_date' => $editingTask['due_date'] ?? ''
            ];
        } else {
            $taskError = 'Task not found.';
        }
    } else {
        $taskError = 'Invalid task.';
    }
}

// Read search and filter values.
$search = trim($_GET['search'] ?? '');
$filterCategory = $_GET['category_id'] ?? '';
$filterStatus = $_GET['status_id'] ?? '';
$filterPriority = $_GET['priority'] ?? '';

$sql = "
    SELECT
        t.*,
        c.name AS category_name,
        s.name AS status_name
    FROM tasks t
    INNER JOIN categories c
        ON c.id = t.category_id
        AND c.user_id = t.user_id
    INNER JOIN statuses s
        ON s.id = t.status_id
        AND s.user_id = t.user_id
    WHERE t.user_id = ?
";

$params = [$userId];

if ($search !== '') {
    $sql .= " AND (t.title LIKE ? OR t.description LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

if (ctype_digit((string)$filterCategory) && (int)$filterCategory > 0) {
    $sql .= " AND t.category_id = ?";
    $params[] = (int)$filterCategory;
}

if (ctype_digit((string)$filterStatus) && (int)$filterStatus > 0) {
    $sql .= " AND t.status_id = ?";
    $params[] = (int)$filterStatus;
}

if (in_array($filterPriority, ['Low', 'Medium', 'High'], true)) {
    $sql .= " AND t.priority = ?";
    $params[] = $filterPriority;
}

$sql .= " ORDER BY
    CASE WHEN t.due_date IS NULL THEN 1 ELSE 0 END,
    t.due_date ASC,
    t.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

