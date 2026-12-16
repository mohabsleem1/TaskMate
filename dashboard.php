
<?php
require_once __DIR__ . "/includes/dashboard-logic.php";
require_once __DIR__ . "/includes/layout.php";

ob_start();
?>

<section class="dashboard">

    <h1>
        Welcome, <?= e($_SESSION['user_name'] ?? 'User') ?>!
    </h1>

    <p class="auth-subtitle">
        Here's an overview of your tasks and progress.
    </p>

    <!-- Statistics -->

    <div class="dashboard-grid">

        <div class="stat-card">
            <h3>Total Tasks</h3>
            <p><?= (int) $stats['total'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Tasks</h3>
            <p><?= (int) $stats['pending'] ?></p>
        </div>

        <div class="stat-card">
            <h3>In Progress</h3>
            <p><?= (int) $stats['in_progress'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Completed Tasks</h3>
            <p><?= (int) $stats['completed'] ?></p>
        </div>

        <div class="stat-card">
            <h3>Categories</h3>
            <p><?= (int) $totalCategories ?></p>
        </div>

    </div>

    <!-- Recent Tasks -->

    <div class="section-card">

        <h2>Recent Tasks</h2>

        <?php if (empty($recentTasks)): ?>

            <p>You haven't added any tasks yet.</p>

            <a href="tasks.php" class="nav-button">
                Add Your First Task
            </a>

        <?php else: ?>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($recentTasks as $task): ?>

                            <tr>
                                <td><?= e($task['title']) ?></td>

                                <td>
                                    <?= e($task['category_name'] ?? 'None') ?>
                                </td>

                                <td>
                                    <?= e($task['status_name'] ?? 'None') ?>
                                </td>

                                <td>
                                    <?= e($task['priority']) ?>
                                </td>

                                <td>
                                    <?= e($task['due_date'] ?? 'No date') ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

            </div>

        <?php endif; ?>

    </div>

    <!-- Upcoming Tasks -->

    <div class="section-card">

        <h2>Upcoming Tasks</h2>

        <?php if (empty($upcomingTasks)): ?>

            <p>You don't have any upcoming tasks.</p>

        <?php else: ?>

            <div class="table-responsive">

                <table>
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($upcomingTasks as $task): ?>

                            <tr>
                                <td><?= e($task['title']) ?></td>

                                <td>
                                    <?= e($task['category_name'] ?? 'None') ?>
                                </td>

                                <td>
                                    <?= e($task['status_name'] ?? 'None') ?>
                                </td>

                                <td>
                                    <?= e($task['priority']) ?>
                                </td>

                                <td>
                                    <?= e($task['due_date']) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>

            </div>

        <?php endif; ?>

        <a href="tasks.php" class="nav-button">
            Manage Tasks
        </a>

    </div>

</section>

<?php
$content = ob_get_clean();

renderLayout("Dashboard", $content, true);
?>
