<?php
session_start();
include 'includes/db.php';

// 1. Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Logika Simpan / Update Profile
if (isset($_POST['update_profile'])) {
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $instansi = mysqli_real_escape_string($conn, $_POST['instansi']);
    
    // Update data teks dulu
    mysqli_query($conn, "UPDATE users SET bio='$bio', instansi='$instansi' WHERE id='$user_id'");

    // 3. Logika Upload Foto
    if ($_FILES['photo']['name'] != "") {
        $target_dir = "uploads/"; // Sudah pakai 's' sesuai request lu
        $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $foto_name = "user_" . $user_id . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $foto_name;

        // Pindahkan file dari form ke folder uploads
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_file)) {
            // Update nama file foto di database
            mysqli_query($conn, "UPDATE users SET photo='$foto_name' WHERE id='$user_id'");
        }
    }
    header("Location: profile.php?status=updated");
}

// 4. Ambil data user terbaru untuk ditampilkan di form
$res = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Profile - SponsorLink</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        .profile-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 500px; margin: 50px auto; text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .profile-img { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 5px solid #10b981; margin-bottom: 20px; background: #eee; }
        .form-group { text-align: left; margin-bottom: 15px; }
        .form-group label { font-weight: bold; display: block; margin-bottom: 5px; color: #333; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        .btn-update { background: #10b981; color: white; border: none; padding: 15px; border-radius: 10px; cursor: pointer; width: 100%; font-weight: bold; font-size: 16px; }
        .btn-update:hover { background: #059669; }
        .back-link { display: block; margin-top: 20px; color: #666; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body style="background: #f3f4f6;">

    <div class="profile-card">
        <form action="" method="POST" enctype="multipart/form-data">
            <h2>User Profile</h2>
            
            <?php 
                $gambar = $user['photo'] ? $user['photo'] : 'default.png'; 
            ?>
            <img src="uploads/<?php echo $gambar; ?>" class="profile-img" alt="Foto Profil">
            
            <div class="form-group">
                <label>Ganti Foto Profil</label>
                <input type="file" name="photo" accept="image/*">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" value="<?php echo $user['username']; ?>" disabled style="background: #f9f9f9; color: #999;">
            </div>

            <div class="form-group">
                <label>Instansi / Organisasi</label>
                <input type="text" name="instansi" value="<?php echo $user['instansi']; ?>" placeholder="Contoh: BEM UNESA / Karang Taruna">
            </div>

            <div class="form-group">
                <label>Bio Singkat</label>
                <textarea name="bio" rows="3" placeholder="Ceritakan sedikit tentang dirimu..."><?php echo $user['bio']; ?></textarea>
            </div>

            <button type="submit" name="update_profile" class="btn-update">Simpan Perubahan</button>
            
            <a href="dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
        </form>
    </div>

</body>
</html>