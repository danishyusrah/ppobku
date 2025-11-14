<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Dashboard Pengguna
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
                 <a href="<?= site_url('auth/logout') ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-red-600">Logout</a>
            </div>
        </header>

        <!-- Main Card -->
        <main class="bg-white/70 backdrop-blur-xl rounded-2xl shadow-lg p-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, <?= esc(session()->get('name')) ?>!</h1>
            <p class="text-gray-600 mt-2">Ini adalah halaman dashboard Anda.</p>

            <!-- Tampilan Saldo -->
            <div class="mt-8">
                <p class="text-gray-600">Saldo Anda saat ini:</p>
                <p class="text-4xl font-bold text-green-600">Rp <?= number_format($balance, 0, ',', '.') ?></p>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-center items-center gap-4">
                <a href="<?= site_url('/') ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H5.21l-.94-3.762A1 1 0 003 1z" />
                    </svg>
                    <span>Belanja Lagi</span>
                </a>
                <a href="<?= site_url('dashboard/history') ?>" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                    </svg>
                    <span>Lihat Riwayat Transaksi</span>
                </a>
            </div>

        </main>
    </div>
</div>
<?= $this->endSection() ?>
