<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { width: 90%; max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .header { text-align: center; border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }
        .header h1 { color: #0d6efd; }
        .content p { margin: 0 0 10px; }
        .content strong { color: #555; }
        .footer { text-align: center; font-size: 0.9em; color: #777; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details-table th, .details-table td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        .details-table th { background-color: #f8f9fa; }
        .token { background-color: #e9ecef; padding: 10px; border-radius: 4px; font-family: monospace; text-align: center; font-size: 1.2em; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?= esc($title) ?></h1>
        </div>
        <div class="content">
            <p>Halo <strong><?= esc($user->name) ?></strong>,</p>
            <p>Berikut adalah detail transaksi Anda:</p>

            <table class="details-table">
                <tr>
                    <th>Order ID</th>
                    <td><?= esc($transaction->order_id) ?></td>
                </tr>
                <tr>
                    <th>Produk</th>
                    <td><?= esc($product->product_name) ?></td>
                </tr>
                 <tr>
                    <th>Tujuan</th>
                    <td><?= esc($transaction->customer_no) ?></td>
                </tr>
                <tr>
                    <th>Total Harga</th>
                    <td>Rp <?= number_format($transaction->total_price, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><strong><?= esc(ucfirst($transaction->status)) ?></strong></td>
                </tr>
                 <tr>
                    <th>Tanggal</th>
                    <td><?= date('d M Y, H:i', strtotime($transaction->created_at)) ?></td>
                </tr>
            </table>

            <?php if ($transaction->status === 'completed' && !empty($transaction->provider_details)): ?>
                <?php $details = json_decode($transaction->provider_details, true); ?>
                <?php if (isset($details['sn']) && !empty($details['sn'])): ?>
                    <p style="margin-top: 20px;">Berikut adalah SN/Token Anda:</p>
                    <div class="token"><?= esc($details['sn']) ?></div>
                <?php endif; ?>
            <?php endif; ?>

             <?php if ($transaction->status === 'refunded'): ?>
                <p style="margin-top: 20px;">Dana sebesar Rp <?= number_format($transaction->total_price, 0, ',', '.') ?> telah dikembalikan ke saldo akun Anda.</p>
            <?php endif; ?>

        </div>
        <div class="footer">
            <p>Terima kasih telah bertransaksi di Pulsanya Bang.</p>
        </div>
    </div>
</body>
</html>
