
<?php
require_once __DIR__ . "/includes/profile-logic.php";
require_once __DIR__ . "/includes/layout.php";

ob_start();
?>

<div class="page-heading">
    <h1>My Profile</h1>
    <p>Manage your account information.</p>
</div>

<!-- Update Profile -->

<div class="form-card">

    <h3>Update Profile</h3>

    <form action="profile.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrfToken()) ?>">

        <input type="hidden" name="action"
               value="update_profile">

        <label for="full_name">Full Name</label>

        <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?= e($profile['full_name']) ?>"
            maxlength="100"
            required
        >

        <label for="email">Email Address</label>

        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($profile['email']) ?>"
            maxlength="150"
            required
        >

        <button type="submit" class="btn primary">
            Save Changes
        </button>

    </form>

</div>

<!-- Change Password -->

<div class="form-card">

    <h3>Change Password</h3>

    <form action="profile.php" method="POST">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrfToken()) ?>">

        <input type="hidden" name="action"
               value="change_password">

        <label for="current_password">Current Password</label>

        <input
            type="password"
            id="current_password"
            name="current_password"
            autocomplete="current-password"
            required
        >

        <label for="new_password">New Password</label>

        <input
            type="password"
            id="new_password"
            name="new_password"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required
        >

        <label for="confirm_password">Confirm New Password</label>

        <input
            type="password"
            id="confirm_password"
            name="confirm_password"
            minlength="8"
            maxlength="72"
            autocomplete="new-password"
            required
        >

        <button type="submit" class="btn primary">
            Change Password
        </button>

    </form>

</div>

<!-- Delete Account -->

<div class="form-card">

    <h3>Delete Account</h3>

    <p>
        This action is permanent. All your tasks,
        categories and statuses will be deleted.
    </p>

    <form action="profile.php" method="POST" data-confirm>

        <input type="hidden" name="csrf_token"
               value="<?= e(csrfToken()) ?>">

        <input type="hidden" name="action"
               value="delete_account">

        <label for="delete_password">Enter Your Password</label>

        <input
            type="password"
            id="delete_password"
            name="password"
            autocomplete="current-password"
            required
        >

        <button
            type="submit"
            class="btn"
            style="background:#a94442;color:white"
        >
            Delete Account
        </button>

    </form>

</div>

<?php
$content = ob_get_clean();

renderLayout("Profile", $content, true);
?>
