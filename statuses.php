
<?php

require_once __DIR__ . "/includes/status-logic.php";
require_once __DIR__ . "/includes/layout.php";

ob_start();

?>

<div class="page-heading">

    <h1>Task Statuses</h1>

    <p>Manage the statuses of your tasks.</p>

</div>

<?php if (!empty($errors)): ?>

    <div class="error-message">

        <?php foreach ($errors as $error): ?>

            <p><?= e($error) ?></p>

        <?php endforeach; ?>

    </div>

<?php endif; ?>


<!-- CREATE / EDIT STATUS -->

<div class="form-card">

    <h3>
        <?= $editStatus ? "Edit Status" : "Create Status" ?>
    </h3>

    <form action="statuses.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="<?= $editStatus ? "update" : "create" ?>"
        >

        <?php if ($editStatus): ?>

            <input
                type="hidden"
                name="status_id"
                value="<?= e($editStatus["id"]) ?>"
            >

        <?php endif; ?>

        <label for="name">Status Name</label>

        <input
            type="text"
            id="name"
            name="name"
            maxlength="50"
            placeholder="Enter status name"
            value="<?= e($editStatus["name"] ?? "") ?>"
            required
        >

        <button type="submit" class="btn primary">

            <?= $editStatus ? "Update Status" : "Add Status" ?>

        </button>

        <?php if ($editStatus): ?>

            <a href="statuses.php" class="btn secondary">
                Cancel
            </a>

        <?php endif; ?>

    </form>

</div>


<!-- STATUS LIST -->

<div class="section-card">

    <h2>Your Statuses</h2>

    <?php if (empty($statuses)): ?>

        <p>You haven't created any statuses yet.</p>

    <?php else: ?>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Status Name</th>
                        <th>Tasks</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($statuses as $index => $status): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td>
                                <span class="badge-status">
                                    <?= e($status["name"]) ?>
                                </span>
                            </td>

                            <td><?= e($status["task_count"]) ?></td>

                            <td>

                                <a
                                    href="statuses.php?edit=<?= e($status["id"]) ?>"
                                    class="btn secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="statuses.php"
                                    method="POST"
                                    class="inline-form"
                                    onsubmit="return confirm('Are you sure you want to delete this status?');"
                                >

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(csrfToken()) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="delete"
                                    >

                                    <input
                                        type="hidden"
                                        name="status_id"
                                        value="<?= e($status["id"]) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn primary"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php

$content = ob_get_clean();

renderLayout("Statuses", $content, true);

?>
