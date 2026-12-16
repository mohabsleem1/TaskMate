
<?php
require_once __DIR__ . "/account.php";

requireLogin();

$userId = currentUserId();

// Handle profile forms
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifyCsrfToken();

    $action = $_POST['action'] ?? '';

    // =========================
    // Update Profile
    // =========================

    if ($action === 'update_profile') {

        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (
            $fullName === '' ||
            mb_strlen($fullName, 'UTF-8') > 100
        ) {
            setFlash("Name is required and must not exceed 100 characters.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150
        ) {
            setFlash("Please enter a valid email address (maximum 150 bytes).", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        // Check whether another user already uses this email
        $stmt = $pdo->prepare("
            SELECT id
            FROM users
            WHERE email = ?
              AND id <> ?
            LIMIT 1
        ");

        $stmt->execute([$email, $userId]);

        if ($stmt->fetch()) {
            setFlash("This email address is already used by another account.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        try {
            $stmt = $pdo->prepare("
                UPDATE users
                SET full_name = ?, email = ?
                WHERE id = ?
            ");

            $stmt->execute([$fullName, $email, $userId]);

            $_SESSION['user_name'] = $fullName;

            setFlash("Profile updated successfully!", "success");

        } catch (PDOException $e) {
            error_log($e->getMessage());
            setFlash("Could not update your profile. Please check your email address.", "error");
        }

        header("Location: profile.php", true, 303);
        exit;
    }

    // =========================
    // Change Password
    // =========================

    if ($action === 'change_password') {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $stmt = $pdo->prepare("
            SELECT password
            FROM users
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            setFlash("Your current password is incorrect.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        if (
            strpos($newPassword, "\0") !== false ||
            mb_strlen($newPassword, 'UTF-8') < 8 ||
            strlen($newPassword) > 72
        ) {
            setFlash("New password must be at least 8 characters and no more than 72 bytes.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            setFlash("New password and confirmation do not match.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            UPDATE users
            SET password = ?
            WHERE id = ?
        ");

        $stmt->execute([$hashedPassword, $userId]);

        // Refresh session security after password change
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);

        setFlash("Password changed successfully!", "success");

        header("Location: profile.php", true, 303);
        exit;
    }

    // =========================
    // Delete Account
    // =========================

    if ($action === 'delete_account') {

        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("
            SELECT password
            FROM users
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            setFlash("The password you entered is incorrect.", "error");
            header("Location: profile.php", true, 303);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // Delete tasks first because they reference categories and statuses
            $stmt = $pdo->prepare("
                DELETE FROM tasks
                WHERE user_id = ?
            ");
            $stmt->execute([$userId]);

            $stmt = $pdo->prepare("
                DELETE FROM categories
                WHERE user_id = ?
            ");
            $stmt->execute([$userId]);

            $stmt = $pdo->prepare("
                DELETE FROM statuses
                WHERE user_id = ?
            ");
            $stmt->execute([$userId]);

            $stmt = $pdo->prepare("
                DELETE FROM users
                WHERE id = ?
            ");
            $stmt->execute([$userId]);

            $pdo->commit();

            // End the current session
            $_SESSION = [];

            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_destroy();

            header("Location: login.php", true, 303);
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            setFlash("Could not delete your account. Please try again.", "error");

            header("Location: profile.php", true, 303);
            exit;
        }
    }

    setFlash("Invalid request.", "error");
    header("Location: profile.php", true, 303);
    exit;
}

// Get current user's profile information
$stmt = $pdo->prepare("
    SELECT full_name, email
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$userId]);
$profile = $stmt->fetch();

if (!$profile) {
    redirect("logout.php");
}
