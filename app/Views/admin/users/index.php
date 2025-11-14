<?= $this->extend('admin/layouts/app') ?>

<?= $this->section('title') ?>
<?= esc($title ?? 'Manajemen Pengguna') ?>
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Manajemen Pengguna
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <p class="text-gray-600">Berikut adalah daftar semua pengguna yang terdaftar di aplikasi Anda.</p>
</div>

<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full leading-normal">
            <thead>
                <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Email</th>
                    <th class="py-3 px-6 text-center">Role</th>
                    <th class="py-3 px-6 text-left">Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
                <?php if (empty($users)) : ?>
                    <tr>
                        <td colspan="4" class="text-center py-10">
                            <p class="text-lg">Belum ada data pengguna lain.</p>
                        </td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($users as $user) : ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                <span class="font-medium"><?= esc($user->name) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= esc($user->email) ?></span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="bg-blue-200 text-blue-700 py-1 px-3 rounded-full text-xs font-semibold"><?= esc(ucfirst($user->role)) ?></span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span><?= date('d M Y, H:i', strtotime($user->created_at)) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
