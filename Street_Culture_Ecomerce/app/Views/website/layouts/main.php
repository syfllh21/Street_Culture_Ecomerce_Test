<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Street Culture | Official Store' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SEO -->
    <meta name="description" content="<?= $description ?? 'Street Culture official streetwear store.' ?>">
    <meta name="keywords" content="streetwear, hoodie, t-shirt, street culture, fashion brand">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cart.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/product.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/detail.css') ?>">

</head>

<body>

    <!-- NAVBAR -->
    <?= $this->include('website/partials/navbar') ?>

    <!-- CONTENT -->
    <main class="pt-5">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <?= $this->include('website/partials/footer') ?>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CUSTOM JS -->
    <script src="<?= base_url('assets/js/script.js') ?>"></script>


</body>

</html>