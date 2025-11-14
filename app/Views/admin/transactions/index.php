<?= $this->extend('admin/layouts/app') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Manajemen Transaksi') ?>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Manajemen Transaksi
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <p class="text-gray-600">Berikut adalah daftar semua transaksi yang telah dilakukan di aplikasi Anda.</p>
</div>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Order ID</th>
                    <th class="py-3 px-6 text-left">Pengguna</th>
                    <th class="py-3 px-6 text-left">Produk</th>
                    <th class="py-3 px-6 text-left">Tujuan</th>
                    <th class="py-3 px-6 text-right">Total Harga</th>
                    <th class="py-3 px-6 text-center">Status</th>
                    <th class="py-3 px-6 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php if (empty($transactions)) : ?>
                    <tr>
                        <td colspan="7" class="text-center py-10">
                            <p class="text-lg">Belum ada data transaksi.</p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($transactions as $trx) : ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                <span class="font-medium"><?= esc($trx->order_id) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= esc($trx->user_name) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= esc($trx->product_name) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= esc($trx->customer_no) ?></span>
                            </td>
                            <td class="py-3 px-6 text-right">
                                <span>Rp <?= number_format($trx->total_price, 0, ',', '.') ?></span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?php
                                    $statusClass = '';
                                    switch ($trx->status) {
                                        case 'completed':
                                        case 'success':
                                            $statusClass = 'bg-green-200 text-green-700';
                                            break;
                                        case 'pending':
                                            $statusClass = 'bg-yellow-200 text-yellow-700';
                                            break;
                                        case 'failed':
                                        case 'cancel':
                                        case 'expire':
                                            $statusClass = 'bg-red-200 text-red-700';
                                            break;
                                        default:
                                            $statusClass = 'bg-gray-200 text-gray-700';
                                    }
                                ?>
                                <span class="<?= $statusClass ?> py-1 px-3 rounded-full text-xs font-semibold"><?= esc(ucfirst($trx->status)) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= date('d M Y, H:i', strtotime($trx->created_at)) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
