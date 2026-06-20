<?php
session_start();
$colors = $_SESSION['favorite_colors'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Result Colors</title>
    <style>
        .swatch { width: 100%; padding: 18px; color: #fff; border-radius: 6px; margin-bottom: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .swatch .label { font-weight: 700; }
        .container { max-width: 720px; }
    </style>
</head>
<body class="p-5">
    <div class="container">
        <h2 class="mb-4">type your favorite Colors</h2>

        <?php if (!$colors): ?>
            <div class="alert alert-warning">No colors found in session. Please <a href="favorite_color.php">send colors</a>.</div>
        <?php else: ?>
            <?php foreach ($colors as $i => $c):
                $label = htmlspecialchars($c ?: '—');
                $bg = htmlspecialchars($c ?: '#777');

                $style = $c ? "background: {$bg}; color: #fff;" : "background: #777; color: #fff;";
            ?>
                <div class="swatch" style="<?= $style ?>">
                    <div class="label">My Favorite Color <?= ($i + 1) ?>: <?= $label ?></div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="mt-3">
            <a href="favorite_color.php">Edit colors</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
