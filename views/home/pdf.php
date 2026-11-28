<?php

use Carbon\Carbon;

// Tanggal berita & waktu unduh, format Indonesia + WIB
$tglBerita = Carbon::parse($news['created_at'], 'Asia/Jakarta')
    ->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';
$tglUnduh = Carbon::now('Asia/Jakarta')
    ->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 45px 55px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.9;
        }

        .brand {
            font-size: 10px;
            letter-spacing: 1px;
            color: #6c757d;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .kategori {
            display: inline-block;
            background: #e7f0ff;
            color: #0d6efd;
            border: 1px solid #b6d4fe;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: bold;
        }

        h1 {
            font-size: 24px;
            line-height: 1.3;
            color: #111827;
            margin: 18px 0 10px;
        }

        .meta {
            color: #6c757d;
            font-size: 11px;
            padding-bottom: 12px;
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 18px;
        }

        .gambar {
            width: 100%;
            margin-bottom: 18px;
        }

        .isi {
            text-align: justify;
        }

        .footer {
            margin-top: 30px;
            padding-top: 8px;
            border-top: 1px solid #dee2e6;
            font-size: 10px;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="brand">PWEB UKRIM — Portal Berita</div>

    <span class="kategori"><?= htmlspecialchars($news['category_name']) ?></span>

    <h1><?= htmlspecialchars($news['title']) ?></h1>

    <div class="meta">
        Ditulis oleh <strong><?= htmlspecialchars($news['user_name'] ?? 'Admin') ?></strong>
        &bull; <?= $tglBerita ?>
    </div>

    <?php if (!empty($imageData)): ?>
        <img class="gambar" src="<?= $imageData ?>" alt="">
    <?php endif; ?>

    <div class="isi"><?= nl2br(htmlspecialchars($news['content'])) ?></div>

    <div class="footer">Diunduh dari PWEB UKRIM pada <?= $tglUnduh ?></div>
</body>

</html>