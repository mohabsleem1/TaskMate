
<?php

require_once __DIR__ . "/functions.php";

function renderLayout($title, $content, $loggedIn = false) {

    $flash = getFlash();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($title) ?> | TaskMate</title>

    <link rel="stylesheet" href="/TaskMate/assets/style.css?v=4">

</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">

        <a href="/TaskMate/index.php" class="logo">
            TaskMate.
        </a>

        <button
            class="menu-toggle"
            id="menuToggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="navLinks"
            type="button"
        >
            ☰
        </button>

        <nav class="nav-links" id="navLinks">

            <?php if ($loggedIn): ?>

                <a href="/TaskMate/dashboard.php">Dashboard</a>

                <a href="/TaskMate/tasks.php">Tasks</a>

                <a href="/TaskMate/categories.php">Categories</a>

                <a href="/TaskMate/statuses.php">Statuses</a>

                <a href="/TaskMate/profile.php">Profile</a>

                <form action="/TaskMate/logout.php"
                      method="POST"
                      class="inline-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <button type="submit" class="nav-logout">
                        Logout
                    </button>

                </form>

            <?php else: ?>

                <a href="/TaskMate/index.php">Home</a>

                <a href="/TaskMate/login.php">Login</a>

                <a href="/TaskMate/register.php" class="nav-button">
                    Get Started
                </a>

            <?php endif; ?>

        </nav>

    </header>

    <!-- MAIN CONTENT -->

    <main class="container">

        <?php if ($flash): ?>

            <div
                class="flash-message <?= e($flash['type']) ?>"
                role="alert"
            >

                <?= e($flash['message']) ?>

            </div>

        <?php endif; ?>

        <?= $content ?>

    </main>

    <!-- FOOTER -->

    <footer class="footer">

        <p>
            © <?= date("Y") ?> TaskMate. All rights reserved.
        </p>

    </footer>

    <script src="/TaskMate/assets/script.js" defer></script>

</body>

</html>

<?php
}
?>
