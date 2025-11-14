<?= $this->extend('admin/layouts/app') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Edit Produk') ?>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Edit Produk: <?= esc($product->product_name) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="bg-white p-8 rounded-lg shadow-md max-w-2xl mx-auto">
    <a href="<?= site_url('admin/products') ?>" class="text-blue-600 hover:text-blue-800 mb-6 inline-block">
        &larr; Kembali ke Daftar Produk
    </a>

    <form action="<?= site_url('admin/products/update/' . $product->id) ?>" method="post">
        <?= csrf_field() ?>

        <!-- Notifikasi Error -->
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                <p class="font-bold">Terjadi Kesalahan</p>
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Produk</label>
                <input type="text" value="<?= esc($product->product_name) ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight bg-gray-200" readonly>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">SKU</label>
                <input type="text" value="<?= esc($product->product_sku) ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight bg-gray-200" readonly>
            </div>
             <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Harga Beli (Modal)</label>
                <input type="text" value="Rp <?= number_format($product->base_price, 0, ',', '.') ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight bg-gray-200" readonly>
            </div>
            <div>
                <label for="selling_price" class="block text-gray-700 text-sm font-bold mb-2">Harga Jual</label>
                <input type="number" id="selling_price" name="selling_price" value="<?= old('selling_price', $product->selling_price) ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="md:col-span-2">
                <label for="is_active" class="block text-gray-700 text-sm font-bold mb-2">Status Produk</label>
                 <select id="is_active" name="is_active" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="1" <?= old('is_active', $product->is_active) == '1' ? 'selected' : '' ?>>Aktif</option>
                    <option value="0" <?= old('is_active', $product->is_active) == '0' ? 'selected' : '' ?>>Non-Aktif</option>
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg transition duration-300">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
