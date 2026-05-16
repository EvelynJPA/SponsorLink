<?php
session_start();
include 'includes/db.php';

// 1. Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data lengkap sponsor & nama kategorinya
$query = mysqli_query($conn, "SELECT sponsors.*, categories.name as cat_name 
                              FROM sponsors 
                              JOIN categories ON sponsors.category_id = categories.id 
                              WHERE sponsors.id = '$id'");

$data = mysqli_fetch_assoc($query);

// Kalau data nggak ketemu
if (!$data) {
    echo "Sponsor tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail - <?php echo $data['name']; ?></title>
    <link rel="stylesheet" href="css/style.css"> <style>
        .container { max-width: 800px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif; }
        .back-link { text-decoration: none; color: #10b981; font-weight: bold; display: inline-block; margin-bottom: 20px; }
        .header-detail { border-bottom: 2px solid #f3f4f6; padding-bottom: 20px; margin-bottom: 20px; }
        .tag { background: #ecfdf5; color: #10b981; padding: 5px 15px; border-radius: 20px; font-size: 14px; font-weight: bold; }
        .info-box { background: #f9fafb; padding: 20px; border-radius: 10px; margin-top: 20px; }
        .contact-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 20px; }
        .contact-item { padding: 15px; border: 1px solid #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body style="background-color: #f3f4f6;">

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>
        
        <div class="header-detail">
            <span class="tag"><?php echo $data['cat_name']; ?></span>
            <h1 style="margin-top: 10px; color: #1f2937;"><?php echo $data['name']; ?></h1>
        </div>

        <h3>Deskripsi</h3>
        <p style="color: #4b5563; line-height: 1.6;"><?php echo $data['description']; ?></p>

        <div class="info-box">
            <h3 style="margin-top: 0;">Syarat & Ketentuan (Requirements)</h3>
            <p><?php echo $data['requirements'] ?: 'Tidak ada syarat khusus.'; ?></p>
        </div>

        <h3>Benefit</h3>
        <p style="color: #059669; font-weight: bold;"><?php echo $data['benefits']; ?></p>

        <div class="contact-grid">
            <div class="contact-item">
                <strong>📧 Email</strong><br>
                <?php echo $data['email'] ?: '-'; ?>
            </div>
            <div class="contact-item">
                <strong>📸 Instagram</strong><br>
                @<?php echo $data['instagram'] ?: '-'; ?>
            </div>
            <div class="contact-item">
                <strong>💬 WhatsApp</strong><br>
                <?php echo $data['whatsapp'] ?: '-'; ?>
            </div>
        </div>
    </div>

</body>
</html>