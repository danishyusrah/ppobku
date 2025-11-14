<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Riwayat Transaksi') ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="relative w-full min-h-screen bg-slate-50 overflow-hidden">
    <!-- Background shapes -->
    <div class="absolute top-0 left-0 -translate-x-1/3 -translate-y-1/3">
        <div class="w-96 h-96 bg-gradient-to-tr from-cyan-100 to-blue-200 rounded-full blur-3xl opacity-50"></div>
    </div>
    <div class="absolute bottom-0 right-0 translate-x-1/3 translate-y-1/3">
        <div class="w-96 h-96 bg-gradient-to-br from-purple-100 to-indigo-200 rounded-full blur-3xl opacity-50"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex justify-between items-center mb-12">
            <a href="<?= site_url('/') ?>" class="flex items-center space-x-2">
                <svg class="w-10 h-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M168,100h-4v-.5a36,36,0,0,0-72,0V100h-4a20,20,0,0,0-20,20v84a20,20,0,0,0,20,20h80a20,20,0,0,0,20-20V120A20,20,0,0,0,168,100Zm-84,20a4,4,0,0,1,4-4h4v88H88a4,4,0,0,1-4-4Zm80,84H124V116h36v88Zm-48-92.5a20,20,0,0,1,40,0V100H116Zm-23.47,4.07L44,148.43V48a8,8,0,0,1,16,0v87.57l48.53-23.86a8,8,0,1,1,7,14.58l-58.2,28.62A8,8,0,0,1,88,256a8.1,8.1,0,0,1-4.1-1.06,8,8,0,0,1-2.9-10.51Z"></path></svg>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">PULSANYA BANG</h1>
                    <p class="text-sm text-gray-500">Nggak Boleh Ngutang Bang</p>
                </div>
            </a>
            <div class="flex items-center space-x-4">
                <a href="<?= site_url('dashboard') ?>" class="text-gray-600 hover:text-blue-600 font-medium">Dashboard</a>
                <a href="<?= site_url('auth/logout') ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-600">Logout</a>
            </div>
        </header>

        <!-- History Card -->
        <main class="bg-white/70 backdrop-blur-xl rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Transaksi Anda</h2>

            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Detail Transaksi</th>
                                <th class="py-3 px-6 text-right">Harga</th>
                                <th class="py-3 px-6 text-center">Status</th>
                                <th class="py-3 px-6 text-left">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php if (empty($transactions)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center py-10">
                                        <p class="text-lg">Anda belum memiliki riwayat transaksi.</p>
                                        <a href="<?= site_url('/') ?>" class="text-blue-600 hover:underline">Mulai Belanja Sekarang</a>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($transactions as $trx) : ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                                        <td class="py-3 px-6 text-left">
                                            <p class="font-medium text-gray-800"><?= esc($trx->product_name) ?></p>
                                            <p class="text-xs text-gray-500">Order ID: <?= esc($trx->order_id) ?></p>
                                            <p class="text-xs text-gray-500">Tujuan: <?= esc($trx->customer_no) ?></p>
                                            
                                            <!-- MENAMPILKAN DETAIL DARI DIGIFLAZZ -->
                                            <?php if (!empty($trx->provider_details)): ?>
                                                <?php $details = json_decode($trx->provider_details, true); ?>
                                                <?php if (json_last_error() === JSON_ERROR_NONE && is_array($details)): ?>
                                                    <div class="mt-2 text-xs border-t pt-2">
                                                        <?php if (isset($details['sn']) && !empty($details['sn'])): ?>
                                                            <p><strong>SN/Token:</strong> <span class="font-mono bg-gray-200 px-1 rounded"><?= esc($details['sn']) ?></span></p>
                                                        <?php endif; ?>
                                                        <?php if (isset($details['message']) && !empty($details['message'])): ?>
                                                            <p><strong>Pesan:</strong> <?= esc($details['message']) ?></p>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 px-6 text-right">
                                            <span>Rp <?= number_format($trx->total_price, 0, ',', '.') ?></span>
                                        </td>
                                        <td class="py-3 px-6 text-center">
                                            <?php
                                                $statusClass = '';
                                                switch ($trx->status) {
                                                    case 'completed': case 'success':
                                                        $statusClass = 'bg-green-200 text-green-700'; break;
                                                    case 'pending': case 'processing':
                                                        $statusClass = 'bg-yellow-200 text-yellow-700'; break;
                                                    case 'failed': case 'cancel': case 'expire': case 'refunded':
                                                        $statusClass = 'bg-red-200 text-red-700'; break;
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
        </main>
    </div>
</div>
<?= $this->endSection() ?>
