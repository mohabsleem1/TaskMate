
<?php

require_once __DIR__ . "/db.php";
require_once __DIR__ . "/functions.php";

requireLogin();

$userId = currentUserId();

$errors = [];
$success = "";

$editCategory = null;

/* =================================
   HANDLE POST ACTIONS
================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $action = $_POST["action"] ?? "";

    /* CREATE CATEGORY */

    if ($action === "create") {

        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");

        if ($name === "") {
            $errors[] = "Category name is required.";
        } elseif (strlen($name) > 100) {
            $errors[] = "Category name must not exceed 100 characters.";
        }

        if (strlen($description) > 65535) {
            $errors[] = "Description is too long.";
        }

        if (empty($errors)) {

            $stmt = $pdo->prepare(
                "INSERT INTO categories (user_id, name, description)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $userId,
                $name,
                $description !== "" ? $description : null
            ]);

            setFlash("Category created successfully!");

            header("Location: categories.php", true, 303);
            exit;
        }
    }

    /* UPDATE CATEGORY */

    elseif ($action === "update") {

        $categoryId = filter_var(
            $_POST["category_id"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");

        if (!$categoryId) {
            $errors[] = "Invalid category.";
        }

        if ($name === "") {
            $errors[] = "Category name is required.";
        } elseif (strlen($name) > 100) {
            $errors[] = "Category name must not exceed 100 characters.";
        }

        if (strlen($description) > 65535) {
            $errors[] = "Description is too long.";
        }

        if (empty($errors)) {

            $check = $pdo->prepare(
                "SELECT id FROM categories
                 WHERE id = ? AND user_id = ?"
            );

            $check->execute([$categoryId, $userId]);

            if (!$check->fetch()) {

                $errors[] = "Category not found.";

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE categories
                     SET name = ?, description = ?
                     WHERE id = ? AND user_id = ?"
                );

                $stmt->execute([
                    $name,
                    $description !== "" ? $description : null,
                    $categoryId,
                    $userId
                ]);

                setFlash("Category updated successfully!");

                header("Location: categories.php", true, 303);
                exit;
            }
        }
    }

    /* DELETE CATEGORY */

    elseif ($action === "delete") {

        $categoryId = filter_var(
            $_POST["category_id"] ?? null,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1]]
        );

        if (!$categoryId) {

            $errors[] = "Invalid category.";

        } else {

            $check = $pdo->prepare(
                "SELECT id FROM categories
                 WHERE id = ? AND user_id = ?"
            );

            $check->execute([$categoryId, $userId]);

            if (!$check->fetch()) {

                $errors[] = "Category not found.";

            } else {

                $count = $pdo->prepare(
                    "SELECT COUNT(*) FROM tasks
                     WHERE category_id = ? AND user_id = ?"
                );

                $count->execute([$categoryId, $userId]);

                if ((int)$count->fetchColumn() > 0) {

                    $errors[] = "This category is being used by tasks. Reassign or delete those tasks first.";

                } else {

                    try {

                        $delete = $pdo->prepare(
                            "DELETE FROM categories
                             WHERE id = ? AND user_id = ?"
                        );

                        $delete->execute([$categoryId, $userId]);

                        setFlash("Category deleted successfully!");

                        header("Location: categories.php", true, 303);
                        exit;

                    } catch (PDOException $e) {

                        error_log($e->getMessage());

                        $errors[] = "This category cannot be deleted because it is in use.";
                    }
                }
            }
        }
    }
}

/* =================================
   LOAD CATEGORY FOR EDITING
================================= */

if (isset($_GET["edit"])) {

    $editId = filter_var(
        $_GET["edit"],
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if (!$editId) {

        $errors[] = "Invalid category.";

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, description
             FROM categories
             WHERE id = ? AND user_id = ?"
        );

        $stmt->execute([$editId, $userId]);

        $editCategory = $stmt->fetch();

        if (!$editCategory) {
            $errors[] = "Category not found.";
        }
    }
}

/* =================================
   LOAD USER CATEGORIES
================================= */

$stmt = $pdo->prepare(
    "SELECT
        c.id,
        c.name,
        c.description,
        COUNT(t.id) AS task_count
     FROM categories c
     LEFT JOIN tasks t
        ON t.category_id = c.id
        AND t.user_id = c.user_id
     WHERE c.user_id = ?
     GROUP BY c.id, c.user_id, c.name, c.description
     ORDER BY c.id DESC"
);

$stmt->execute([$userId]);

$categories = $stmt->fetchAll();
