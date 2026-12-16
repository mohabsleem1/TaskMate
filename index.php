
<?php
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/layout.php";

$loggedIn = isLoggedIn();

ob_start();
?>

<section class="hero">

    <div class="hero-content">

        <span class="tag">YOUR PRODUCTIVITY COMPANION</span>

        <?php if ($loggedIn): ?>

            <h1>
                Welcome Back!<br>
                Ready to be productive?
            </h1>

            <p>
                Continue managing your tasks,
                organizing your priorities and achieving your goals.
            </p>

            <div class="hero-buttons">

                <a href="dashboard.php" class="btn primary">
                    Go to Dashboard
                </a>

                <a href="profile.php" class="btn secondary">
                    My Profile
                </a>

            </div>

        <?php else: ?>

            <h1>
                Organize your work.<br>
                Achieve your goals.
            </h1>

            <p>
                TaskMate helps you manage your tasks,
                organize your priorities and stay productive.
            </p>

            <div class="hero-buttons">

                <a href="register.php" class="btn primary">
                    Get Started
                </a>

                <a href="login.php" class="btn secondary">
                    Login
                </a>

            </div>

        <?php endif; ?>

    </div>

    <div class="hero-card">

        <h3>Today's Progress</h3>

        <h2>Stay Focused</h2>

        <p>
            Plan your day and complete your tasks.
        </p>

        <div class="progress">
            <div class="progress-fill"></div>
        </div>

        <small>Keep going!</small>

    </div>

</section>

<?php
$content = ob_get_clean();

renderLayout("Home", $content, $loggedIn);
?>
