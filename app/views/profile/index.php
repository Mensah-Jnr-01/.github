<?php require_once '../app/views/partials/header.php'; ?>

<div class="profile-edit-container" style="max-width: 700px; margin: 40px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 0 15px rgba(0,0,0,0.1);">

    <h2 style="text-align: center; margin-bottom: 30px;">Edit Your Profile</h2>

    <form method="POST" action="<?= BASE_URL ?>/profile/update" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">

        <!-- 👤 Username -->
        <div>
            <label><strong>Username:</strong></label><br>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <!-- 📧 Email -->
        <div>
            <label><strong>Email:</strong></label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <!-- 🔐 Password -->
        <div>
            <label><strong>New Password:</strong></label><br>
            <input type="password" name="password" placeholder="Leave blank to keep current password"
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <div>
            <label><strong>Confirm Password:</strong></label><br>
            <input type="password" name="confirm_password" placeholder="Leave blank to keep current password"
                   style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
        </div>

        <!-- 📝 Bio -->
        <div>
            <label><strong>Bio:</strong></label><br>
            <textarea name="bio" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;"><?= htmlspecialchars($user['bio']) ?></textarea>
        </div>

        <!-- 🖼️ Profile Picture -->
        <div>
            <label><strong>Profile Picture:</strong></label><br>
            <?php if ($user['profile_pic']): ?>
                <img src="<?= BASE_URL . '/' . $user['profile_pic'] ?>" width="120" height="120" style="border-radius: 50%; margin-bottom: 10px;"><br>
            <?php endif; ?>
            <input type="file" name="profile_pic" accept="image/*">
        </div>

        <!-- ✅ Submit -->
        <button type="submit" style="
            background: linear-gradient(to right, darkblue, red, gold);
            color: white;
            padding: 12px;
            font-weight: bold;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            transition: background 0.3s ease;
        ">💾 Update Profile</button>
    </form>

    <!-- ❌ Delete Account -->
    <form method="POST" action="<?= BASE_URL ?>/profile/delete"
          onsubmit="return confirm('Are you sure you want to delete your account?');"
          style="margin-top: 30px; text-align: center;">
        <button type="submit" style="background: none; border: none; color: red; font-weight: bold; cursor: pointer;">🗑️ Delete Account</button>
    </form>
</div>

<?php require_once '../app/views/partials/footer.php'; ?>
