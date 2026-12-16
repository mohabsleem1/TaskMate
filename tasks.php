
<?php

require_once __DIR__ . "/includes/task-logic.php";
require_once __DIR__ . "/includes/layout.php";

ob_start();

$isEditing = $editingTask !== null;
$formAction = $isEditing
    ? "tasks.php?edit=" . (int)$editingTask['id']
    : "tasks.php?new=1";
?>

<div class="page-heading">
    <h1>My Tasks</h1>
    <p>Create, manage and organize your daily tasks.</p>
</div>

<?php if ($taskError !== ''): ?>
    <div class="error-message">
        <?= e($taskError) ?>
    </div>
<?php endif; ?>

<?php if (count($categories) === 0): ?>

    <div class="card">
        <h3>You need a category first</h3>
        <p>
            Create at least one category before adding your first task.
        </p>
        <a href="categories.php" class="btn primary">
            Go to Categories
        </a>
    </div>

<?php else: ?>

    <div class="form-card">

        <h3>
            <?= $isEditing ? "Edit Task" : "Add New Task" ?>
        </h3>

        <form action="<?= e($formAction) ?>" method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden" name="action"
                   value="<?= $isEditing ? 'update' : 'create' ?>">

            <?php if ($isEditing): ?>
                <input type="hidden" name="task_id"
                       value="<?= (int)$editingTask['id'] ?>">
            <?php endif; ?>

            <label for="title">Task Title</label>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                placeholder="Enter task title"
                value="<?= e($taskValues['title']) ?>"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Describe your task"
            ><?= e($taskValues['description']) ?></textarea>

            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int)$category['id'] ?>"
                        <?= (string)$taskValues['category_id'] === (string)$category['id'] ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="status_id">Status</label>
            <select name="status_id" id="status_id" required>
                <option value="">Select Status</option>

                <?php foreach ($statuses as $status): ?>
                    <option
                        value="<?= (int)$status['id'] ?>"
                        <?= (string)$taskValues['status_id'] === (string)$status['id'] ? 'selected' : '' ?>
                    >
                        <?= e($status['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <label for="priority">Priority</label>
            <select name="priority" id="priority" required>
                <option value="Low"
                    <?= $taskValues['priority'] === 'Low' ? 'selected' : '' ?>>
                    Low
                </option>

                <option value="Medium"
                    <?= $taskValues['priority'] === 'Medium' ? 'selected' : '' ?>>
                    Medium
                </option>

                <option value="High"
                    <?= $taskValues['priority'] === 'High' ? 'selected' : '' ?>>
                    High
                </option>
            </select>

            <label for="due_date">Due Date</label>
            <input
                type="date"
                id="due_date"
                name="due_date"
                value="<?= e($taskValues['due_date']) ?>"
            >

            <button type="submit" class="btn primary">
                <?= $isEditing ? "Save Changes" : "Add Task" ?>
            </button>

            <?php if ($isEditing): ?>
                <a href="tasks.php" class="btn">
                    Cancel
                </a>
            <?php endif; ?>

        </form>
    </div>

<?php endif; ?>


<!-- Search and Filters -->

<div class="form-card">
    <h3>Search and Filter Tasks</h3>

    <form action="tasks.php" method="GET">

        <label for="search">Search</label>
        <input
            type="text"
            id="search"
            name="search"
            placeholder="Search by task title or description"
            value="<?= e($search) ?>"
        >

        <label for="filter_category">Category</label>
        <select name="category_id" id="filter_category">
            <option value="">All Categories</option>

            <?php foreach ($categories as $category): ?>
                <option
                    value="<?= (int)$category['id'] ?>"
                    <?= (string)$filterCategory === (string)$category['id'] ? 'selected' : '' ?>
                >
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="filter_status">Status</label>
        <select name="status_id" id="filter_status">
            <option value="">All Statuses</option>

            <?php foreach ($statuses as $status): ?>
                <option
                    value="<?= (int)$status['id'] ?>"
                    <?= (string)$filterStatus === (string)$status['id'] ? 'selected' : '' ?>
                >
                    <?= e($status['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="filter_priority">Priority</label>
        <select name="priority" id="filter_priority">
            <option value="">All Priorities</option>
            <option value="Low" <?= $filterPriority === 'Low' ? 'selected' : '' ?>>Low</option>
            <option value="Medium" <?= $filterPriority === 'Medium' ? 'selected' : '' ?>>Medium</option>
            <option value="High" <?= $filterPriority === 'High' ? 'selected' : '' ?>>High</option>
        </select>

        <button type="submit" class="btn primary">
            Apply Filters
        </button>

        <a href="tasks.php" class="btn">
            Clear Filters
        </a>

    </form>
</div>


<!-- Tasks Table -->

<div class="table-wrapper">

    <h3>Your Tasks</h3>

    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Category</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($tasks) === 0): ?>

                <tr>
                    <td colspan="6">
                        No tasks found.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($tasks as $task): ?>

                    <tr>
                        <td>
                            <strong><?= e($task['title']) ?></strong>

                            <?php if (!empty($task['description'])): ?>
                                <p><?= e($task['description']) ?></p>
                            <?php endif; ?>
                        </td>

                        <td><?= e($task['category_name']) ?></td>

                        <td>
                            <form action="tasks.php" method="POST">

                                <input type="hidden" name="csrf_token"
                                       value="<?= e(csrfToken()) ?>">

                                <input type="hidden" name="action"
                                       value="change_status">

                                <input type="hidden" name="task_id"
                                       value="<?= (int)$task['id'] ?>">

                                <select name="status_id">
                                    <?php foreach ($statuses as $status): ?>
                                        <option
                                            value="<?= (int)$status['id'] ?>"
                                            <?= (string)$task['status_id'] === (string)$status['id'] ? 'selected' : '' ?>
                                        >
                                            <?= e($status['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit" class="btn">
                                    Update
                                </button>

                            </form>
                        </td>

                        <td><?= e($task['priority']) ?></td>

                        <td>
                            <?= !empty($task['due_date'])
                                ? e($task['due_date'])
                                : 'No date' ?>
                        </td>

                        <td>
                            <a
                                href="tasks.php?edit=<?= (int)$task['id'] ?>"
                                class="btn"
                            >
                                Edit
                            </a>

                            <form
                                action="tasks.php"
                                method="POST"
                                class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this task?');"
                            >

                                <input type="hidden" name="csrf_token"
                                       value="<?= e(csrfToken()) ?>">

                                <input type="hidden" name="action"
                                       value="delete">

                                <input type="hidden" name="task_id"
                                       value="<?= (int)$task['id'] ?>">

                                <button type="submit" class="btn">
                                    Delete
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php
$content = ob_get_clean();
renderLayout("Tasks", $content, true);
?>
