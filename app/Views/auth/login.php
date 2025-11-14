<?= $this->extend('layouts/app') ?>

<?= $this->section('title') ?>
Login Akun
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md p-8 space-y-6 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-gray-800">Login</h2>
        <p class="text-center text-gray-600">Selamat datang kembali!</p>

        <!-- Menampilkan pesan error atau sukses dari session -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="px-4 py-3 text-sm text-green-700 bg-green-100 border border-green-400 rounded" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="px-4 py-3 text-sm text-red-700 bg-red-100 border border-red-400 rounded" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="px-4 py-3 text-sm text-red-700 bg-red-100 border border-red-400 rounded" role="alert">
                <ul class="list-disc list-inside">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="space-y-6" action="<?= url_to('AuthController::attemptLogin') ?>" method="post">
            <?= csrf_field() ?>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Alamat Email</label>
                <input type="email" name="email" id="email" 
                       class="w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                       value="<?= old('email') ?>" required>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" id="password"
                       class="w-full px-3 py-2 mt-1 text-gray-900 bg-gray-50 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                       required>
            </div>

            <div>
                <button type="submit"
                        class="w-full px-4 py-2 font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Login
                </button>
            </div>
        </form>

        <p class="text-sm text-center text-gray-600">
            Belum punya akun? <a href="<?= url_to('AuthController::register') ?>" class="font-medium text-indigo-600 hover:text-indigo-500">Daftar di sini</a>
        </p>
    </div>
</div>
<?= $this->endSection() ?>
