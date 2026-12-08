<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->section('title', 'Bibliothèque') ?> · Bibliothèque</title>
    <link rel="stylesheet" href="<?= $e($base_url) ?>assets/css/app.css">
    <?= $this->section('head') ?>
</head>
<body>
<?= $this->section('content') ?>
<script nonce="<?= $e($csp_nonce) ?>" src="<?= $e($base_url) ?>assets/js/app.js"></script>
</body>
</html>
