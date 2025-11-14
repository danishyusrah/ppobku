<?= $this->extend('layouts/app') ?>

<?= $this->section('content') ?>

<?php
// Helper untuk memetakan nama kategori ke ikon SVG
function getCategoryIcon(string $categoryName): string
{
    $map = [
        'PULSA' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22c-5 0-8-2-8-8 0-4 1-6 4-6 2 0 3 1 3 3 0 1-1.5 2-4 2-1.5 0-2.5 1-2.5 2.5 0 2.5 2.5 3.5 6.5 3.5s6.5-1 6.5-3.5c0-1.5-1-2.5-2.5-2.5-2.5 0-4-1-4-2 0-2 1-3 3-3 3 0 6 2 6 6 0 6-3 8-8 8z"/>
            </svg>',
        'DATA' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" y1="9" x2="20" y2="9"/>
                <line x1="4" y1="15" x2="20" y2="15"/>
                <line x1="10" y1="3" x2="8" y2="21"/>
                <line x1="16" y1="3" x2="14" y2="21"/>
            </svg>',
        'E-MONEY' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="10" rx="2" ry="2"/>
                <path d="M12 12h.01"/>
            </svg>',
        'PLN' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>',
        'GAMES' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 12h12M12 6v12"/>
                <path d="m17.07 17.07-1.41 1.41M6.34 6.34l-1.41 1.41"/>
                <path d="m17.07 6.93-1.41-1.41M6.34 17.66l-1.41-1.41"/>
                <path d="m9 17 3-3-3-3"/>
                <path d="m15 7-3 3 3 3"/>
            </svg>',
        'GAS' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s-8-4.5-8-11.5a8 8 0 1 1 16 0c0 7-8 11.5-8 11.5z"/>
                <path d="m12 12-2 4h4l-2-4"/>
                <path d="m10 9 2-2 2 2"/>
            </svg>',
        'AKTIVASI PERDANA' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16v12H4z"/>
                <path d="M4 16L2 22l6-2"/>
                <path d="m10.5 9.5 3 3"/>
                <path d="m13.5 9.5-3 3"/>
            </svg>',
        'AKTIVASI VOUCHER' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 18V8a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2z"/>
                <path d="M8 12h.01"/>
                <path d="M12 12h.01"/>
                <path d="M16 12h.01"/>
            </svg>',
        'MASA AKTIF' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 22h14"/>
                <path d="M5 2h14"/>
                <path d="M17 22v-4.172a2 2 0 0 0-.586-1.414L12 12l-4.414 4.414A2 2 0 0 0 7 17.828V22"/>
                <path d="M7 2v4.172a2 2 0 0 0 .586 1.414L12 12l4.414-4.414A2 2 0 0 0 17 6.172V2"/>
            </svg>',
        'PAKET SMS & TELEPON' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m3 11 18-5v12L3 14v-3z"/>
                <path d="M3 8V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1"/>
            </svg>',
        'PIN' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            </svg>',
        'TV' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="15" rx="2" ry="2"/>
                <polyline points="17 2 12 7 7 2"/>
            </svg>',
        'VOUCHER' => '
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2.5 7.5L5 5l2.5 2.5"/>
                <path d="m14 14 5 5"/>
                <path d="M19 5l-5 5"/>
                <path d="m2.5 16.5 5-5"/>
                <path d="M9 12l-1.5-1.5"/>
                <path d="m16.5 7.5-1.5-1.5"/>
                <path d="M12 9l-1.5-1.5"/>
                <circle cx="6.5" cy="17.5" r="1.5"/>
                <circle cx="17.5" cy="6.5" r="1.5"/>
            </svg>',
    ];
    return $map[strtoupper($categoryName)] ?? '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="12" cy="5" r="1"/><circle cx="12" cy="19" r="1"/></svg>';
}
?>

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
        <header class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8">
            <div class="flex items-center space-x-3 self-start sm:self-center">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-600" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M168,100h-4v-.5a36,36,0,0,0-72,0V100h-4a20,20,0,0,0-20,20v84a20,20,0,0,0,20,20h80a20,20,0,0,0,20-20V120A20,20,0,0,0,168,100Zm-84,20a4,4,0,0,1,4-4h4v88H88a4,4,0,0,1-4-4Zm80,84H124V116h36v88Zm-48-92.5a20,20,0,0,1,40,0V100H116Zm-23.47,4.07L44,148.43V48a8,8,0,0,1,16,0v87.57l48.53-23.86a8,8,0,1,1,7,14.58l-58.2,28.62A8,8,0,0,1,88,256a8.1,8.1,0,0,1-4.1-1.06,8,8,0,0,1-2.9-10.51Z"></path></svg>
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-800">PULSANYA BANG</h1>
                    <p class="text-xs sm:text-sm text-gray-500">Nggak Boleh Ngutang Bang</p>
                </div>
            </div>
            <div class="flex items-center space-x-3 self-end sm:self-center">
                 <?php if(session()->get('isLoggedIn')): ?>
                     <a href="<?= site_url(session()->get('role') === 'admin' ? 'admin/dashboard' : 'dashboard') ?>" class="text-gray-600 hover:text-blue-600 font-medium flex items-center space-x-2 text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 256 256"><path d="M128,24a104,104,0,1,0,104,104A104.11,104.11,0,0,0,128,24ZM74.08,197.5a64,64,0,0,1,107.84,0,87.83,87.83,0,0,1-107.84,0ZM96,120a32,32,0,1,1,32,32A32,32,0,0,1,96,120Zm97.76,66.41a79.66,79.66,0,0,0-42.23-34.54,48,48,0,1,0-59.06,0,79.66,79.66,0,0,0-42.23,34.54,88,88,0,1,1,143.52,0Z"></path></svg>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="<?= site_url('auth/logout') ?>" class="bg-red-500 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-sm font-semibold hover:bg-red-600">Logout</a>
                <?php else: ?>
                    <a href="<?= site_url('auth/login') ?>" class="text-gray-600 hover:text-blue-600 font-medium text-sm sm:text-base">Masuk</a>
                    <a href="<?= site_url('auth/register') ?>" class="bg-blue-600 text-white px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-sm font-semibold hover:bg-blue-700">Daftar</a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Main Card -->
        <main id="main-card" class="bg-white/70 backdrop-blur-xl rounded-2xl shadow-lg p-6 sm:p-8 transition-all duration-300">
            <!-- Grid Kategori -->
            <div id="category-selection" class="grid grid-cols-4 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-x-2 gap-y-4 sm:gap-4 mb-6">
                <?php foreach($categories as $category): ?>
                <div class="category-item text-center group cursor-pointer" data-category="<?= esc($category->category_name) ?>">
                    <div class="icon-container bg-blue-100 text-blue-600 w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center mx-auto transition-all duration-300 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white shadow">
                        <?= getCategoryIcon(strtoupper($category->category_name)) ?>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm font-semibold text-gray-700 break-words"><?= esc(ucwords(strtolower($category->category_name))) ?></p>
                </div>
                <?php endforeach; ?>
                 <div class="category-item text-center group cursor-pointer" data-category="LAINNYA">
                    <div class="icon-container bg-gray-100 text-gray-600 w-14 h-14 sm:w-16 sm:h-16 rounded-2xl flex items-center justify-center mx-auto transition-all duration-300 group-hover:scale-110 group-hover:bg-gray-600 group-hover:text-white shadow">
                        <?= getCategoryIcon('LAINNYA') ?>
                    </div>
                    <p class="mt-2 text-xs sm:text-sm font-semibold text-gray-700">Lainnya</p>
                </div>
            </div>

            <!-- Input dengan Deteksi Provider -->
            <div class="relative">
                <input type="text" id="customer-no-input" placeholder="Masukkan Nomor HP / ID Pelanggan" class="w-full pl-6 pr-28 py-3 sm:py-4 text-center text-base sm:text-lg bg-slate-100 border-2 border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" />
                <div id="provider-logo" class="absolute right-4 top-1/2 -translate-y-1/2 h-8 flex items-center justify-center pointer-events-none">
                    <!-- Logo/nama provider akan muncul di sini -->
                </div>
            </div>

            <!-- Container untuk menampilkan produk -->
            <div id="product-list-container" class="mt-6"></div>
        </main>
        
        <!-- Promo Section -->
        <section class="mt-12">
             <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi dan Promo</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                 <?php foreach ($promos as $promo): ?>
                    <div class="bg-white rounded-2xl shadow-md overflow-hidden group">
                        <img src="<?= $promo['image'] ?>" alt="Promo" class="w-full h-40 object-cover transition-transform duration-300 group-hover:scale-105">
                        <div class="p-4">
                            <h3 class="font-bold text-gray-700"><?= esc($promo['title']) ?></h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Keuntungan Section -->
        <section class="mt-16 text-center">
            <h2 class="text-2xl font-extrabold text-gray-800 mb-2">Keuntungan Menggunakan Layanan Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto mb-8">Beli pulsa dan paket data sangat mudah dan aman, pembayaran kami menggunakan Payment Gateway terpercaya</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-6 rounded-2xl shadow">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M239.81,182.52,204,146.71l-44.1,44.1a8,8,0,0,1-11.32,0L91.86,134.1,23.48,202.48a8,8,0,0,1-13-9l34-84.87-43-43a8,8,0,0,1,2.54-13.51l88-29.33a8,8,0,0,1,9.36,9.36l-29.33,88a8,8,0,0,1-13.51,2.54l-43-43,38.29,95.73,44.1-44.1a8,8,0,0,1,11.32,0L184,219.71l46.52-46.51a8,8,0,1,1,11.31-11.32ZM208,48a16,16,0,1,0-16,16A16,16,0,0,0,208,48Z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-800">MUDAH</h3>
                </div>
                 <div class="bg-white p-6 rounded-2xl shadow">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M242.3,106.84,173.1,28.2a15.92,15.92,0,0,0-13.1-6.2H80A16,16,0,0,0,64,40V80H40a16,16,0,0,0-16,16v32a16,16,0,0,0,16,16h8v48a16,16,0,0,0,16,16h40v16a16,16,0,0,0,16,16h32a16,16,0,0,0,16-16V208h10.8a15.92,15.92,0,0,0,13.1-6.2l69.2-78.64A16,16,0,0,0,242.3,106.84ZM160,224H128V208h32Zm0-32H112V176h48ZM80,40h72v40H80ZM40,144V96H152v48Zm189.2-26.8-69.2,78.64a.09.09,0,0,1-.07,0H176V160a16,16,0,0,0-16-16H40a.09.09,0,0,1,0-.07l69.2-78.65a.09.09,0,0,1,.07,0H152V80a16,16,0,0,0,16,16h48a.09.09,0,0,1,0,.07Z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-800">CEPAT</h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M222.18,124.23a27.94,27.94,0,0,0-24.77-18.23H192V88a8,8,0,0,0-8-8H160V48a8,8,0,0,0-8-8H104a8,8,0,0,0-8,8v32H72a8,8,0,0,0-8,8v18.05H58.59a27.94,27.94,0,0,0-24.77,18.23,7.92,7.92,0,0,0,1.2,8.44l80,80a8,8,0,0,0,11.32,0l80-80A7.92,7.92,0,0,0,222.18,124.23ZM128,202.69,57.37,132.06a12,12,0,0,1,10.55-5.86h28.18a8,8,0,0,0,8-8V88h32v30.2a8,8,0,0,0,8,8h28.18a12,12,0,0,1,10.55,5.86Z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-800">AMAN</h3>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow">
                    <svg class="w-12 h-12 mx-auto text-blue-600 mb-4" xmlns="http://www.w3.org/2000/svg" width="192" height="192" fill="currentColor" viewBox="0 0 256 256"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm64-88a64,64,0,0,1-92.4,56.91,8,8,0,0,1,4-14.91,48,48,0,0,0,68.8-42,8,8,0,0,1,15.91,1.94,64.2,64.2,0,0,1-1.32,12.39A8,8,0,0,1,176,160a8,8,0,0,1-8-8,48.18,48.18,0,0,0-1-9.33,47.92,47.92,0,0,0-78-30.61,8,8,0,0,1-15.82-3.88A64,64,0,0,1,192,128Z"></path></svg>
                    <h3 class="text-lg font-semibold text-gray-800">CS 24 JAM</h3>
                </div>
            </div>
        </section>

        <!-- Footer -->
         <footer class="mt-16 border-t pt-8 text-sm text-gray-500">
             <div class="flex flex-col sm:flex-row justify-between items-center">
                <div class="flex flex-wrap gap-x-6 gap-y-2 mb-4 sm:mb-0">
                     <a href="#" class="hover:text-blue-600">Tentang Kami</a>
                     <a href="#" class="hover:text-blue-600">Blog</a>
                     <a href="#" class="hover:text-blue-600">Kemitraan</a>
                     <a href="#" class="hover:text-blue-600">Pengaduan</a>
                     <a href="#" class="hover:text-blue-600">Testimoni</a>
                </div>
                <div class="flex items-center space-x-4">
                    <p>Metode Pembayaran</p>
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/QRIS_logo.svg/1200px-QRIS_logo.svg.png" alt="QRIS" class="h-6">
                </div>
             </div>
             <div class="mt-4 flex flex-col sm:flex-row justify-between items-center">
                 <p>&copy; <?= date('Y') ?> Pulsanya Bang. All rights reserved.</p>
                 <div class="flex items-center space-x-4 mt-4 sm:mt-0">
                     <a href="#" class="hover:text-blue-600">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 256 256"><path d="M128,80a48,48,0,1,0,48,48A48.05,48.05,0,0,0,128,80Zm0,80a32,32,0,1,1,32-32A32,32,0,0,1,128,160ZM176,24H80A56.06,56.06,0,0,0,24,80v96a56.06,56.06,0,0,0,56,56h96a56.06,56.06,0,0,0,56-56V80A56.06,56.06,0,0,0,176,24Zm40,152a40,40,0,0,1-40,40H80a40,40,0,0,1-40-40V80A40,40,0,0,1,80,40h96a40,40,0,0,1,40,40ZM192,76a12,12,0,1,1-12-12A12,12,0,0,1,192,76Z"></path></svg>
                     </a>
                     <a href="#" class="hover:text-blue-600">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 256 256"><path d="M232,80v96a8,8,0,0,1-8,8H176V128h24a8,8,0,0,1,0,16H176v40H144V128h24a8,8,0,0,1,0,16H144v40H112V112a8,8,0,0,1,8-8h16V80a32,32,0,0,0-32-32H80A32,32,0,0,0,48,80v96a8,8,0,0,1-8,8H32a8,8,0,0,1-8-8V80A8,8,0,0,1,32,72H48V80a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V72h16a8,8,0,0,1,8,8v16h16V80a8,8,0,0,1,8-8h16A8,8,0,0,1,232,80Z"></path></svg>
                     </a>
                 </div>
             </div>
        </footer>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categoryItems = document.querySelectorAll('.category-item');
        const productContainer = document.getElementById('product-list-container');
        const customerNoInput = document.getElementById('customer-no-input');
        const providerLogoContainer = document.getElementById('provider-logo');
        let detectedProvider = null;
        
        const providerPrefixes5 = {
            'by.U': ['08515']
        };

        const providerPrefixes4 = {
            'Telkomsel': ['0811', '0812', '0813', '0821', '0822', '0852', '0853', '0823', '0851'],
            'Indosat': ['0814', '0815', '0816', '0855', '0856', '0857', '0858'],
            'XL': ['0817', '0818', '0819', '0859', '0877', '0878'],
            'Axis': ['0831', '0832', '0833', '0838'],
            'Tri': ['0895', '0896', '0897', '0898', '0899'],
            'Smartfren': ['0881', '0882', '0883', '0884', '0885', '0886', '0887', '0888', '0889']
        };

        function detectProvider(number) {
            if (number.length >= 5) {
                const prefix5 = number.substring(0, 5);
                for (const provider in providerPrefixes5) {
                    if (providerPrefixes5[provider].includes(prefix5)) return provider;
                }
            }
            if (number.length >= 4) {
                const prefix4 = number.substring(0, 4);
                for (const provider in providerPrefixes4) {
                    if (providerPrefixes4[provider].includes(prefix4)) return provider;
                }
            }
            return null;
        }

        const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

        function fetchProducts(categoryName, brand = null) {
            categoryItems.forEach(i => {
                const iconContainer = i.querySelector('.icon-container');
                iconContainer.classList.remove('bg-blue-600', 'text-white', 'scale-110');
                if (!iconContainer.classList.contains('bg-gray-100')) {
                    iconContainer.classList.add('bg-blue-100', 'text-blue-600');
                }
            });
            const activeItem = document.querySelector(`.category-item[data-category="${categoryName}"]`);
            if (activeItem) {
                activeItem.querySelector('.icon-container').classList.add('bg-blue-600', 'text-white', 'scale-110');
            }
            
            productContainer.innerHTML = `<div class="text-center py-10"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div><p class="mt-4 text-gray-600">Memuat produk...</p></div>`;

            let fetchUrl = `<?= site_url('api/products') ?>?category=${encodeURIComponent(categoryName)}`;
            if (brand && (categoryName.toUpperCase() === 'PULSA' || categoryName.toUpperCase() === 'DATA')) {
                 fetchUrl += `&brand=${encodeURIComponent(brand)}`;
            }

            fetch(fetchUrl)
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.error || 'Network response was not ok'); });
                    }
                    return response.json();
                })
                .then(data => {
                    productContainer.innerHTML = '';
                    if (data.error) {
                         productContainer.innerHTML = `<p class="text-center text-red-500 py-10">${data.error}</p>`;
                         return;
                    }

                    const title = document.createElement('h3');
                    title.className = 'text-lg font-bold text-gray-800 mb-4';
                    title.textContent = `Pilih Produk ${categoryName}`;
                    productContainer.appendChild(title);

                    const productGrid = document.createElement('div');
                    productGrid.className = 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4';
                    
                    data.forEach(product => {
                        const productCardHTML = `
                            <div class="product-card border rounded-lg p-4 text-center cursor-pointer hover:shadow-lg hover:border-blue-500 transition-all duration-300 flex flex-col justify-between" data-sku="${product.product_sku}">
                                <p class="font-semibold text-gray-800">${product.product_name}</p>
                                <p class="text-blue-600 font-bold mt-2">${formatRupiah(product.selling_price)}</p>
                            </div>
                        `;
                        productGrid.innerHTML += productCardHTML;
                    });
                    productContainer.appendChild(productGrid);
                })
                .catch(error => {
                    console.error('Error fetching products:', error);
                    productContainer.innerHTML = `<p class="text-center text-red-500 py-10">Gagal memuat produk. Silakan coba lagi nanti.</p>`;
                });
        }

        customerNoInput.addEventListener('input', function() {
            const number = this.value;
            const provider = detectProvider(number);
            
            if (provider) {
                providerLogoContainer.innerHTML = `<span class="font-bold text-blue-600">${provider}</span>`;
                detectedProvider = provider;
                if (number.length >= 4) {
                    const activeCategory = document.querySelector('.category-item .bg-blue-600');
                    if (activeCategory) {
                        const categoryName = activeCategory.closest('.category-item').dataset.category;
                        if(categoryName.toUpperCase() === 'PULSA' || categoryName.toUpperCase() === 'DATA'){
                            fetchProducts(categoryName, detectedProvider);
                        }
                    } else {
                        const pulsaCategory = document.querySelector('.category-item[data-category="PULSA"]');
                        if(pulsaCategory) pulsaCategory.click();
                    }
                }
            } else {
                providerLogoContainer.innerHTML = '';
                detectedProvider = null;
            }
        });
        
        categoryItems.forEach(item => {
            item.addEventListener('click', function() {
                const categoryName = this.dataset.category;
                fetchProducts(categoryName, detectedProvider);
            });
        });

        productContainer.addEventListener('click', function(event) {
            const productCard = event.target.closest('.product-card');
            if (productCard) {
                showPaymentMethodModal(productCard.dataset.sku);
            }
        });

        function showPaymentMethodModal(productSku) {
            Swal.fire({
                title: 'Pilih Metode Pembayaran',
                html: `
                    <p class="mb-4">Silakan pilih metode pembayaran yang Anda inginkan.</p>
                    <div class="flex justify-center gap-4">
                        <button id="pay-balance" class="swal2-confirm swal2-styled" style="background-color: #3b82f6;">Bayar dengan Saldo</button>
                        <button id="pay-gateway" class="swal2-confirm swal2-styled" style="background-color: #10b981;">Payment Gateway</button>
                    </div>`,
                showConfirmButton: false,
                willOpen: () => {
                    document.getElementById('pay-balance').addEventListener('click', () => {
                        handleCheckout(productSku, 'balance');
                        Swal.close();
                    });
                    document.getElementById('pay-gateway').addEventListener('click', () => {
                        handleCheckout(productSku, 'gateway');
                        Swal.close();
                    });
                }
            });
        }

        function handleCheckout(productSku, paymentMethod) {
            const customerNo = customerNoInput.value.trim();

            if (!customerNo) {
                Swal.fire({ icon: 'error', title: 'Oops...', text: 'Harap masukkan Nomor / ID Pelanggan Anda terlebih dahulu!' });
                customerNoInput.focus();
                return;
            }

            Swal.fire({
                title: 'Memproses Transaksi',
                text: 'Mohon tunggu sebentar...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const formData = new FormData();
            formData.append('product_sku', productSku);
            formData.append('customer_no', customerNo);
            formData.append('payment_method', paymentMethod);
            
            fetch('<?= site_url('transaction/checkout') ?>', {
                method: 'POST',
                body: formData,
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(response => {
                if (response.status === 401) return { status: 'error', message: 'Anda harus login untuk melakukan transaksi.' };
                if (response.status === 402) return { status: 'error', message: 'Saldo Anda tidak mencukupi.' };
                return response.json();
            })
            .then(data => {
                Swal.close();

                if (data.status === 'error') {
                     if (data.message === 'Anda harus login untuk melakukan transaksi.') {
                        Swal.fire({
                            icon: 'warning', title: 'Harap Login', text: data.message,
                            showCancelButton: true, confirmButtonText: 'Login Sekarang',
                            footer: '<a href="<?= site_url('auth/register') ?>">Belum punya akun? Daftar di sini.</a>'
                        }).then((result) => {
                            if (result.isConfirmed) window.location.href = '<?= site_url('auth/login') ?>';
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Transaksi Gagal', text: data.message.product_sku || data.message.customer_no || data.message });
                    }
                    return;
                }
                
                if (data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: (result) => Swal.fire('Pembayaran Berhasil!', 'Terima kasih telah melakukan transaksi.', 'success').then(() => window.location.href = '<?= site_url('dashboard/history') ?>'),
                        onPending: (result) => Swal.fire('Menunggu Pembayaran', 'Selesaikan pembayaran Anda sesuai instruksi.', 'info'),
                        onError: (result) => Swal.fire('Pembayaran Gagal!', 'Terjadi kesalahan saat pemrosesan.', 'error'),
                    });
                } else if (paymentMethod === 'balance') {
                    Swal.fire('Berhasil!', data.message, 'success').then(() => window.location.href = '<?= site_url('dashboard/history') ?>');
                }
            })
            .catch(error => {
                Swal.fire({ icon: 'error', title: 'Terjadi Kesalahan', text: 'Tidak dapat terhubung ke server. Silakan coba lagi nanti.' });
                console.error('Checkout error:', error);
            });
        }
    });
</script>
<?= $this->endSection() ?>

