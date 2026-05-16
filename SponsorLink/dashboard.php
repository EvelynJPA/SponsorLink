<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'includes/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SponsorLink - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
</head>
<body>

    <nav class="sidebar">
        <div class="logo">
            <i class="fas fa-link"></i> <span>SponsorLink</span>
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> History & Saved</a></li>
            <li><a href="ai_recommendation.php"><i class="fas fa-robot"></i> AI Recommendation</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li class="logout"><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>

    <main class="main-content">
        <section class="hero">
            <div class="hero-text">
                <h1>Temukan Sponsor Terbaik Untuk Event-mu</h1>
                <p>Platform berbasis AI untuk menghubungkan penyelenggara event dengan brand ternama secara instan.</p>
                <form action="" method="GET" class="search-bar">
                    <select name="kategori" style="flex: 1; border: none; outline: none; background: transparent; font-size: 16px; cursor: pointer;">
                        <option value="">Cari kategori sponsor (Semua...)</option>
                        <?php
                        $cat_query = mysqli_query($conn, "SELECT * FROM categories");
                        while($cat = mysqli_fetch_assoc($cat_query)) {
                            $selected = (isset($_GET['kategori']) && $_GET['kategori'] == $cat['id']) ? 'selected' : '';
                            echo "<option value='".$cat['id']."' $selected>".$cat['name']."</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn-primary">Cari</button>
                </form>
            </div>
        </section>

        <section class="recommendation-section">
            <div class="section-header">
                <h2>Rekomendasi AI Untukmu</h2>
                <span class="badge">Terbaru</span>
            </div>
            
            <div class="card-grid">
                <?php
                // 1. Logika filter kategori
                $filter = "";
                if (isset($_GET['kategori']) && $_GET['kategori'] != "") {
                    $id_kat = mysqli_real_escape_string($conn, $_GET['kategori']);
                    $filter = "WHERE category_id = '$id_kat'";
                }

                // 2. Ambil data
                $sql = "SELECT sponsors.*, categories.name as cat_name 
                        FROM sponsors 
                        JOIN categories ON sponsors.category_id = categories.id 
                        $filter";
                
                $result = mysqli_query($conn, $sql);

                // 3. Looping Card
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <div class="sponsor-card">
                            <div class="card-category"><?php echo $row['cat_name']; ?></div>
                            <h3><?php echo $row['name']; ?></h3>
                            <p class="benefit"><strong>Benefit:</strong> <?php echo $row['benefits']; ?></p>
                            
                            <div class="card-footer">
                                <span class="status"><i class="fas fa-check-circle"></i> Open</span>
                                <div class="button-group" style="display: flex; gap: 10px; margin-top: 10px;">
                                    <a href="detail_sponsor.php?id=<?php echo $row['id']; ?>" class="btn-detail">Lihat Detail</a>
                                    
                                    <a href="save_sponsor.php?id=<?php echo $row['id']; ?>" class="btn-secondary" style="background: #6b7280; color: white; padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 14px; display: flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-bookmark"></i> Simpan
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php
                    } // Penutup While
                } else {
                    echo "<p style='grid-column: 1/-1; text-align: center; color: #6b7280; padding: 40px;'>Belum ada sponsor untuk kategori ini. Coba kategori lain!</p>";
                }
                ?>
            </div>
        </section>
    </main>

</body>
</html>