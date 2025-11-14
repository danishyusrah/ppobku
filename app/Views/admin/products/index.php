<?= $this->extend('admin/layouts/app') ?>

<?= $this->section('title') ?>
Manajemen Produk
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Manajemen Produk
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col md:flex-row justify-between md:items-center gap-4">
    <p class="text-gray-600">Di sini Anda dapat mengelola dan menyinkronkan daftar produk PPOB.</p>
    <div class="flex items-center gap-4 flex-wrap">
        <!-- Form untuk mengatur profit margin -->
        <form action="<?= site_url('admin/settings/update') ?>" method="post" class="flex items-center gap-2">
            <?= csrf_field() ?>
            <input type="hidden" name="setting_key" value="profit_margin">
            <label for="profit_margin" class="text-sm font-medium text-gray-700">Margin Profit:</label>
            <input type="number" id="profit_margin" name="setting_value" value="<?= esc($profit_margin) ?>" class="w-28 shadow-sm appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-300">
                Simpan
            </button>
        </form>

        <a href="<?= site_url('admin/products/sync') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-300 ease-in-out transform hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline-block mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7V9a1 1 0 01-2 0V4a1 1 0 011-1zm15 1a1 1 0 011 1v5a1 1 0 01-2 0V9.099a5.002 5.002 0 00-11.601-2.566 1 1 0 01-1.885-.666A7.002 7.002 0 0119 5.101V4a1 1 0 011-1z" clip-rule="evenodd" />
            </svg>
            Sinkronkan
        </a>
        
        <!-- Form untuk menghapus semua produk -->
        <form id="delete-all-form" action="<?= site_url('admin/products/delete-all') ?>" method="post">
            <?= csrf_field() ?>
            <button type="button" onclick="confirmDeleteAll()" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-300">
                 Hapus Semua
            </button>
        </form>
    </div>
</div>

<!-- Notifikasi -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
        <strong class="font-bold">Sukses!</strong>
        <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')) : ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
        <strong class="font-bold">Gagal!</strong>
        <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Nama Produk</th>
                    <th class="py-3 px-6 text-left">SKU</th>
                    <th class="py-3 px-6 text-right">Harga Jual</th>
                    <th class="py-3 px-6 text-center">Status</th>
                    <th class="py-3 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php if (empty($products)) : ?>
                    <tr>
                        <td colspan="5" class="text-center py-6">
                            <p class="text-lg">Belum ada data produk.</p>
                            <p class="text-gray-500">Silakan klik tombol "Sinkronkan dengan Digiflazz" untuk mengambil data.</p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($products as $product) : ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                <span class="font-medium"><?= esc($product->product_name) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= esc($product->product_sku) ?></span>
                            </td>
                            <td class="py-3 px-6 text-right font-semibold">
                                <span>Rp <?= number_format($product->selling_price, 0, ',', '.') ?></span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?php if ($product->is_active) : ?>
                                    <span class="bg-green-200 text-green-600 py-1 px-3 rounded-full text-xs">Aktif</span>
                                <?php else : ?>
                                    <span class="bg-red-200 text-red-600 py-1 px-3 rounded-full text-xs">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <a href="<?= site_url('admin/products/edit/' . $product->id) ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded-full text-xs">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- PERBAIKAN: Memuat library SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDeleteAll() {
        Swal.fire({
            title: 'Anda Yakin?',
            text: "Tindakan ini akan menghapus SEMUA produk secara permanen dan tidak dapat dibatalkan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika dikonfirmasi, kirim form
                document.getElementById('delete-all-form').submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>

