
<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";

requireLogin();

$userId = currentUserId();

$errors = [];
$editStatus = null;

/* =================================
   HANDLE POST ACTIONS
================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";

    /* CREATE STATUS */

    if ($action === "create") {

        $name = trim($_POST["name"] ?? "");

        $nameLength = function_exists("mb_strlen")
            ? mb_strlen($name, "UTF-8")
            : strlen($name);

        if ($name === "") {
            $errors[] = "Status name is required.";
        } elseif ($nameLength > 50) {
            $errors[] = "Status name must not exceed 50 characters.";
        }

        if (empty($errors)) {

            $stmt = $pdo->prepare(
                "INSERT INTO statuses (user_id, name)
                 VALUES (?, ?)"
            );

            $stmt->execute([$userId, $name]);

            setFlash("Status created successfully!");

            header("Location: statuses.php", true, 303);
            exit;
        }
    }

    /* UPDATE STATUS */

    elseif ($action === "update") {

        $statusId = filter_var(
            $_POST["status_id"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        $name = trim($_POST["name"] ?? "");

        $nameLength = function_exists("mb_strlen")
            ? mb_strlen($name, "UTF-8")
            : strlen($name);

        if (!$statusId) {
            $errors[] = "Invalid status.";
        }

        if ($name === "") {
            $errors[] = "Status name is required.";
        } elseif ($nameLength > 50) {
            $errors[] = "Status name must not exceed 50 characters.";
        }

        if (empty($errors)) {

            $check = $pdo->prepare(
                "SELECT id FROM statuses
                 WHERE id = ? AND user_id = ?"
            );

            $check->execute([$statusId, $userId]);

            if (!$check->fetch()) {

                $errors[] = "Status not found.";

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE statuses
                     SET name = ?
                     WHERE id = ? AND user_id = ?"
                );

                $stmt->execute([
                    $name,
                    $statusId,
                    $userId
                ]);

                setFlash("Status updated successfully!");

                header("Location: statuses.php", true, 303);
                exit;
            }
        }
    }

    /* DELETE STATUS */

    elseif ($action === "delete") {

        $statusId = filter_var(
            $_POST["status_id"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if (!$statusId) {

            $errors[] = "Invalid status.";

        } else {

            $check = $pdo->prepare(
                "SELECT id FROM statuses
                 WHERE id = ? AND user_id = ?"
            );

            $check->execute([$statusId, $userId]);

            if (!$check->fetch()) {

                $errors[] = "Status not found.";

            } else {

                $count = $pdo->prepare(
                    "SELECT COUNT(*) FROM tasks
                     WHERE status_id = ? AND user_id = ?"
                );

                $count->execute([$statusId, $userId]);

                if ((int)$count->fetchColumn() > 0) {

                    $errors[] = "This status is being used by tasks. Reassign or delete those tasks first.";

                } else {

                    try {

                        $delete = $pdo->prepare(
                            "DELETE FROM statuses
                             WHERE id = ? AND user_id = ?"
                        );

                        $delete->execute([$statusId, $userId]);

                        setFlash("Status deleted successfully!");

                        header("Location: statuses.php", true, 303);
                        exit;

                    } catch (PDOException $e) {

                        error_log($e->getMessage());

                        $errors[] = "This status cannot be deleted because it is in use.";
                    }
                }
            }
        }
    }
}

/* =================================
   LOAD STATUS FOR EDITING
================================= */

if (isset($_GET["edit"])) {

    $editId = filter_var(
        $_GET["edit"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if (!$editId) {

        $errors[] = "Invalid status.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name
             FROM statuses
             WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$editId, $userId]);

        $editStatus = $stmt->fetch();

        if (!$editStatus) {
            $errors[] = "Status not found.";
        }
    }
}

/* =================================
   LOAD USER STATUSES
================================= */

$stmt = $pdo->prepare(
    "SELECT
        s.id,
        s.name,
        COUNT(t.id) AS task_count
     FROM statuses s
     LEFT JOIN tasks t
        ON t.status_id = s.id
        AND t.user_id = s.user_id
     WHERE s.user_id = ?
     GROUP BY s.id, s.user_id, s.name
     ORDER BY s.id ASC"
);

$stmt->execute([$userId]);

$statuses = $stmt->fetchAll();

?>
