
<?php
require_once __DIR__ . "/account.php";

requireLogin();

$userId = currentUserId();

// Task Statistics
$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN LOWER(s.name) = 'completed' THEN 1 ELSE 0 END) AS completed,
        SUM(CASE WHEN LOWER(s.name) = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN LOWER(s.name) = 'in progress' THEN 1 ELSE 0 END) AS in_progress
    FROM tasks t
    LEFT JOIN statuses s
        ON s.id = t.status_id
       AND s.user_id = t.user_id
    WHERE t.user_id = ?
");

$stmt->execute([$userId]);
$stats = $stmt->fetch();

// Total Categories
$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM categories
    WHERE user_id = ?
");

$stmt->execute([$userId]);
$totalCategories = $stmt->fetchColumn();

// Recent Tasks
$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.title,
        t.priority,
        t.due_date,
        s.name AS status_name,
        c.name AS category_name
    FROM tasks t
    LEFT JOIN statuses s
        ON s.id = t.status_id
       AND s.user_id = t.user_id
    LEFT JOIN categories c
        ON c.id = t.category_id
       AND c.user_id = t.user_id
    WHERE t.user_id = ?
    ORDER BY t.created_at DESC
    LIMIT 5
");

$stmt->execute([$userId]);
$recentTasks = $stmt->fetchAll();

// Upcoming Tasks
$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.title,
        t.priority,
        t.due_date,
        s.name AS status_name,
        c.name AS category_name
    FROM tasks t
    LEFT JOIN statuses s
        ON s.id = t.status_id
       AND s.user_id = t.user_id
    LEFT JOIN categories c
        ON c.id = t.category_id
       AND c.user_id = t.user_id
    WHERE t.user_id = ?
      AND t.due_date >= CURDATE()
      AND (
          s.name IS NULL
          OR LOWER(s.name) <> 'completed'
      )
    ORDER BY t.due_date ASC
    LIMIT 5
");

$stmt->execute([$userId]);
$upcomingTasks = $stmt->fetchAll();
