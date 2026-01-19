<!-- app/Views/layout/main.php -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SID Telur Asin</title>
    <link rel="stylesheet" href="<?= base_url('css/backend/style.css') ?>">


<body>

    <?= $this->include('layout/sidebar') ?>

    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>

</body>

</html>