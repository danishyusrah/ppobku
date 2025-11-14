<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title', 'PPOB CI4') ?></title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Midtrans Snap.js -->
    <!-- Ganti URL ke production jika sudah live: https://app.midtrans.com/snap/snap.js -->
    <script type="text/javascript"
      src="https://app.sandbox.midtrans.com/snap/snap.js"
      data-client-key="<?= env('midtrans.clientKey') ?>"></script>

    <style>
        .prose { max-width: 80ch; }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <?= $this->renderSection('content') ?>

    <!-- SweetAlert2 untuk notifikasi yang lebih baik -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Render custom scripts from other pages -->
    <?= $this->renderSection('scripts') ?>
    
</body>
</html>

