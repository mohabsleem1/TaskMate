
<?php

require_once __DIR__ . "/includes/account.php";

$errors = [];
$fullName = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $fullName = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if ($fullName === "" || strlen($fullName) > 100) {
        $errors[] = "Please enter a valid full name.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    if ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        try {
            $result = registerUser($fullName, $email, $password);

            if ($result === true) {
                setFlash("Account created successfully! Please login.");
                redirect("login.php");
            }

            $errors[] = $result;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = "Registration failed. Please try again.";
        }
    }
}

require_once __DIR__ . "/includes/layout.php";

ob_start();
?>

<section class="auth-section">
    <div class="auth-card">

        <h1>Create Account</h1>

        <p class="auth-subtitle">
            Join TaskMate and organize your daily tasks.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form id="registerForm" action="register.php" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name"
                   value="<?= e($fullName) ?>"
                   placeholder="Enter your full name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="<?= e($email) ?>"
                   placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   minlength="8" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password"
                   name="confirm_password"
                   minlength="8" required>

            <button type="submit" class="btn primary auth-submit">
                Create Account
            </button>

        </form>

        <p class="auth-footer">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>
</section>

<?php
$content = ob_get_clean();
renderLayout("Register", $content);
?>
