<?php
$profiles = [
    [
        "nama" => "Azka azam mubarok",
        "foto" => "src/Azam.png",
        "yt_id" => "GJUFpppVmZA", 
        "am_path" => "song/seasons/1781856632",
    ],
    [
        "nama" => "Muhammad Ilham Daniswara",
        "foto" => "src/Ilham.png",
        "yt_id" => "hIpyHEgXfm4", 
        "am_path" => "song/no-1-party-anthem/663098051",
        "bio" => "Anak MMA ( murid haidas )"
    ],
        [
        "nama" => "Intazar Lintang Pramanta",
        "foto" => "src/Lintang.png",
        "yt_id" => "muHqHqTobEQ", 
        "am_path" => "song/alonica/1696166668",
        "bio" => "Editornya XR8"
    ],
    [
        "nama" => "Maven Helios Agathon Yesstian",
        "foto" => "src/Maven.png",
        "yt_id" => "WGQlTOjrYNI", 
        "am_path" => "song/boys-a-liar-pt-2/1664929603",
        "bio" => "Designer Game Roblox"
    ],
    [
        "nama" => "Muhammad Gavrila Rafif Prayata",
        "foto" => "src/Rafi.png",
        "yt_id" => "vtpjk1AjsH0", 
        "am_path" => "song/i-thought-i-saw-your-face-today/1839131590",
        "bio" => "Otak Bisnis"
    ]
];

$id = $_GET['id'] ?? 0;
$data = $profiles[$id];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail - <?= $data['nama'] ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" style="color: #1DB954; text-decoration: none; font-weight: bold;">← Balik Lagi yuks</a>
        
        <div class="detail-card" style="margin-top: 20px;">
            <img src="<?= $data['foto'] ?>" class="main-img" style="width: 150px; height: 150px; border-radius: 50%; border: 4px solid #1DB954; object-fit: cover;">
            <h1><?= $data['nama'] ?></h1>
            <p><?= $data['bio'] ?></p>

            <div class="media-container">
                <h4>📺 Youtube Video</h4>
                <iframe width="100%" height="350" src="https://www.youtube.com/embed/<?= $data['yt_id'] ?>" frameborder="0" allowfullscreen style="border-radius:15px; margin-bottom: 20px;"></iframe>
                
                <h4>🍎 Apple Music Favorite</h4>
                <iframe 
                    allow="autoplay *; encrypted-media *; fullscreen *; clipboard-write" 
                    frameborder="0" 
                    height="175" 
                    style="width:100%; max-width:660px; overflow:hidden; border-radius:10px;" 
                    sandbox="allow-forms allow-popups allow-same-origin allow-scripts allow-storage-access-by-user-activation allow-top-navigation-by-user-activation" 
                    src="https://embed.music.apple.com/id/<?= $data['am_path'] ?>&theme=dark">
                </iframe>
            </div>
        </div>
    </div>
</body>
</html>