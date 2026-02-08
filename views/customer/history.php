<?php include 'views/layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8 max-w-5xl">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">Riwayat Pesanan Saya</h2>
        <a href="index.php?page=dashboard" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-green-700 transition flex items-center gap-2">
            <i data-lucide="plus"></i> Pesan Baru
        </a>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex items-center gap-2">
            <i data-lucide="check-circle"></i> Pesanan berhasil dibuat! Mohon tunggu konfirmasi admin.
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <?php if($orders->rowCount() > 0): ?>
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-bold text-gray-600">ID Pesanan</th>
                    <th class="p-4 font-bold text-gray-600">Tanggal</th>
                    <th class="p-4 font-bold text-gray-600">Total Kalori</th>
                    <th class="p-4 font-bold text-gray-600">Jenis Layanan</th>
                    <th class="p-4 font-bold text-gray-600">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php while ($row = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 font-bold text-primary">#<?php echo $row['id_pemesanan']; ?></td>
                    <td class="p-4 text-gray-600"><?php echo date('d F Y', strtotime($row['tanggal_pesan'])); ?></td>
                    <td class="p-4 font-medium"><?php echo $row['total_kalori']; ?> kcal</td>
                    <td class="p-4 capitalize"><?php echo $row['jenis_layanan']; ?></td>
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                            <?php 
                                echo $row['status_pemesanan'] == 'menunggu' ? 'bg-yellow-100 text-yellow-700' : 
                                    ($row['status_pemesanan'] == 'selesai' ? 'bg-green-100 text-green-700' : 
                                    ($row['status_pemesanan'] == 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')); 
                            ?>">
                            <?php echo $row['status_pemesanan']; ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="p-10 text-center text-gray-500">
                <i data-lucide="shopping-bag" class="w-16 h-16 mx-auto mb-4 opacity-50"></i>
                <p class="text-lg">Belum ada riwayat pesanan.</p>
                <a href="index.php?page=dashboard" class="text-primary hover:underline mt-2 inline-block">Mulai pesan sekarang</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
