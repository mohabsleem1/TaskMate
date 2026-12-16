
<?php

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';

function registerUser($fullName, $email, $password) {
    global $pdo;

    $check = $pdo->prepare(
        "SELECT id FROM users WHERE email = ?"
    );
    $check->execute([$email]);

    if ($check->fetch()) {
        return "This email is already registered.";
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    try {
        $pdo->beginTransaction();

        // Create the user
        $stmt = $pdo->prepare(
            "INSERT INTO users (full_name, email, password)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $fullName,
            $email,
            $hashedPassword
        ]);

        // Get the new user's ID
        $userId = $pdo->lastInsertId();

        // Create default task statuses
        $statusStmt = $pdo->prepare(
            "INSERT INTO statuses (user_id, name)
             VALUES (?, ?)"
        );

        $defaultStatuses = [
            "Pending",
            "In Progress",
            "Completed"
        ];

        foreach ($defaultStatuses as $status) {
            $statusStmt->execute([
                $userId,
                $status
            ]);
        }

        $pdo->commit();

        return true;

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        return "Registration failed. Please try again.";
    }
}

function loginUser($email, $password) {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT id, full_name, email, password
         FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_email'] = $user['email'];

    return true;
}

function logoutUser() {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
