
<?php

require_once __DIR__ . "/includes/account.php";

$errors = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verifyCsrfToken();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Validate password
    if ($password === "") {
        $errors[] = "Password is required.";
    }

    // Login
    if (empty($errors)) {

        if (loginUser($email, $password)) {

            setFlash("Welcome back! You are logged in.");

            redirect("dashboard.php");

        } else {

            $errors[] = "Incorrect email or password.";

        }
    }
}

require_once __DIR__ . "/includes/layout.php";

ob_start();

?>

<section class="auth-section">

    <div class="auth-card">

        <h1>Welcome Back</h1>

        <p class="auth-subtitle">
            Login to manage your daily tasks.
        </p>

        <!-- Error Messages -->

        <?php if (!empty($errors)): ?>

            <div class="error-message">

                <?php foreach ($errors as $error): ?>

                    <p><?= e($error) ?></p>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <!-- Login Form -->

        <form action="login.php" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                placeholder="Enter your email"
                required
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit" class="auth-submit">
                Login
            </button>

        </form>

        <p class="auth-footer">

            Don't have an account?

            <a href="register.php">Create Account</a>

        </p>

    </div>

</section>

<?php

$content = ob_get_clean();

renderLayout("Login", $content);

?>
