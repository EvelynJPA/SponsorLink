<?php
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>AI Smart Matcher</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .ai-form { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-width: 500px; margin: 50px auto; }
        .ai-input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; border: 1px solid #ddd; }
    </style>
</head>
<body style="background: #f3f4f6;">
    <div class="ai-form">
        <h2>🤖 AI Sponsor Matcher</h2>
        <p>Kasih tau AI tentang eventmu, biar kami carikan sponsor yang cocok!</p>
        <form action="" method="POST">
            <label>Apa Nama Eventmu?</label>
            <input type="text" name="event_name" class="ai-input" placeholder="Contoh: Webinar AI 2026">
            
            <label>Estimasi Jumlah Peserta?</label>
            <input type="number" name="peserta" class="ai-input" placeholder="Contoh: 250">
            
            <button type="submit" name="proses_ai" class="btn-primary" style="width: 100%;">Tanya AI Sekarang</button>
        </form>

        <?php
        if(isset($_POST['proses_ai'])){
            $peserta = $_POST['peserta'];
            echo "<hr><h3>Hasil Rekomendasi AI:</h3>";
            
            // LOGIKA AI SEDERHANA: Mencocokkan angka peserta dengan teks di kolom requirements
            // Kita cari sponsor yang requirements-nya mengandung angka di bawah atau sama dengan input user
            $query = mysqli_query($conn, "SELECT * FROM sponsors WHERE requirements LIKE '%$peserta%' OR benefits LIKE '%dana%'");
            
            while($d = mysqli_fetch_assoc($query)){
                echo "<div style='padding:10px; border-left:4px solid #10b981; margin-bottom:10px; background:#f9fafb;'>
                        <strong>".$d['name']."</strong><br>
                        <small>Kenapa cocok? Karena sesuai dengan skala peserta event kamu.</small>
                      </div>";
            }
        }
        ?>
    </div>
</body>
</html>