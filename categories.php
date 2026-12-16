
<?php

require_once __DIR__ . "/includes/catalog-logic.php";
require_once __DIR__ . "/includes/layout.php";

ob_start();

?>

<div class="page-heading">

    <h1>Categories</h1>

    <p>Organize your tasks into categories.</p>

</div>

<?php if (!empty($errors)): ?>

    <div class="error-message">

        <?php foreach ($errors as $error): ?>

            <p><?= e($error) ?></p>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

<!-- CREATE / EDIT CATEGORY -->

<div class="form-card">

    <h3>
        <?= $editCategory ? "Edit Category" : "Create Category" ?>
    </h3>

    <form action="categories.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <input
            type="hidden"
            name="action"
            value="<?= $editCategory ? "update" : "create" ?>"
        >

        <?php if ($editCategory): ?>

            <input
                type="hidden"
                name="category_id"
                value="<?= e($editCategory["id"]) ?>"
            >

        <?php endif; ?>

        <label for="name">Category Name</label>

        <input
            type="text"
            id="name"
            name="name"
            maxlength="100"
            placeholder="Enter category name"
            value="<?= e($editCategory["name"] ?? "") ?>"
            required
        >

        <label for="description">Description (Optional)</label>

        <textarea
            id="description"
            name="description"
            placeholder="Category description"
        ><?= e($editCategory["description"] ?? "") ?></textarea>

        <button type="submit" class="btn primary">

            <?= $editCategory ? "Update Category" : "Add Category" ?>

        </button>

        <?php if ($editCategory): ?>

            <a href="categories.php" class="btn secondary">
                Cancel
            </a>

        <?php endif; ?>

    </form>

</div>

<!-- CATEGORY LIST -->

<div class="section-card">

    <h2>Your Categories</h2>

    <?php if (empty($categories)): ?>

        <p>You haven't created any categories yet.</p>

    <?php else: ?>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Tasks</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($categories as $index => $category): ?>

                        <tr>

                            <td><?= $index + 1 ?></td>

                            <td><?= e($category["name"]) ?></td>

                            <td>
                                <?= e($category["description"] ?? "—") ?>
                            </td>

                            <td><?= e($category["task_count"]) ?></td>

                            <td>

                                <a
                                    href="categories.php?edit=<?= e($category["id"]) ?>"
                                    class="btn secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="categories.php"
                                    method="POST"
                                    class="inline-form"
                                    onsubmit="return confirm('Are you sure you want to delete this category?');"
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
                                        name="category_id"
                                        value="<?= e($category["id"]) ?>"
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

renderLayout("Categories", $content, true);

?>
