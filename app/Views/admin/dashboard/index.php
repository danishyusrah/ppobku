<?= $this->extend('admin/layouts/app') ?>

<?= $this->section('title') ?>
Admin Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Selamat Datang, <?= esc(session()->get('name')) ?>!
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="prose max-w-none">
    <p>Ini adalah halaman utama Panel Admin Anda. Dari sini Anda dapat memantau seluruh aspek aplikasi PPOB.</p>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-xl font-semibold text-gray-700">Total Pengguna</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2"><?= number_format($totalUsers ?? 0, 0, ',', '.') ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-xl font-semibold text-gray-700">Transaksi Berhasil</h3>
            <p class="text-3xl font-bold text-green-600 mt-2"><?= number_format($successfulTransactions ?? 0, 0, ',', '.') ?></p>
        </div>
        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <h3 class="text-xl font-semibold text-gray-700">Pendapatan Hari Ini</h3>
            <p class="text-3xl font-bold text-yellow-600 mt-2">Rp <?= number_format($todayRevenue ?? 0, 0, ',', '.') ?></p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

