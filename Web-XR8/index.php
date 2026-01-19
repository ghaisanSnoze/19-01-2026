<?php
$profiles = [
    ["nama" => "Azam", "foto" => "src/Azam.png"],
    ["nama" => "Ilham", "foto" => "src/Ilham.png"],
    ["nama" => "Lintang", "foto" => "src/Lintang.png"],
    ["nama" => "Maven",   "foto" => "src/Maven.png"],
    ["nama" => "Rafi", "foto" => "src/Rafi.png"]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas 5 Teman</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>5 Teman Saya :) </h1>
        <div class="profile-grid">
            <?php foreach ($profiles as $id => $p): ?>
            <div class="card">
                <img src="<?= $p['foto'] ?>" alt="<?= $p['nama'] ?>">
                <h3><?= $p['nama'] ?></h3>
                <a href="detail.php?id=<?= $id ?>" class="btn-detail">Pencet Aku!</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>