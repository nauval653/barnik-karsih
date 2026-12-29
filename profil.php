<?php
require_once 'header.php';

$msg = '';
$user_id = $_SESSION['user_id'];

if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $avatar_url = mysqli_real_escape_string($conn, $_POST['avatar_url']);
    $password = $_POST['password'];

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $q = "UPDATE users SET fullname='$fullname', avatar_url='$avatar_url', password='$hash' WHERE id='$user_id'";
    } else {
        $q = "UPDATE users SET fullname='$fullname', avatar_url='$avatar_url' WHERE id='$user_id'";
    }

    if (mysqli_query($conn, $q)) {
        $_SESSION['fullname'] = $fullname;
        $msg = "Profil berhasil diperbarui!";
        echo "<script>setTimeout(() => window.location='profil.php', 1000);</script>";
    }
}

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'"));
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa-solid fa-user-gear text-primary me-2"></i> Pengaturan Profil User & Avatar Icon</h5>

            <?php if($msg): ?>
                <div class="alert alert-success fw-bold py-2 shadow-sm"><?= $msg ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="text-center mb-4">
                    <img src="<?= htmlspecialchars($user['avatar_url']) ?>" id="avatarPreview" class="avatar-img shadow" style="width: 100px; height: 100px;">
                    <div class="mt-2 small text-muted fw-bold">Preview Avatar Profil Sidebar</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" class="form-control fw-bold bg-light" value="<?= htmlspecialchars($user['username']) ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="fullname" class="form-control fw-bold" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">URL Icon / Avatar Foto Profil (Unsplash/Imgur/URL Public)</label>
                    <input type="url" name="avatar_url" id="avatarUrlInput" class="form-control fw-bold" value="<?= htmlspecialchars($user['avatar_url']) ?>" oninput="updateAvatarPreview()" required>
                    <small class="text-muted fw-bold">Contoh: https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150</small>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" name="password" class="form-control fw-bold" placeholder="Ketik password baru jika ingin diganti">
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary fw-bold w-100 py-2 shadow">
                    <i class="fa-solid fa-save me-1"></i> Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function updateAvatarPreview() {
    const url = document.getElementById('avatarUrlInput').value;
    if(url) {
        document.getElementById('avatarPreview').src = url;
    }
}
</script>

<?php require_once 'footer.php'; ?>
