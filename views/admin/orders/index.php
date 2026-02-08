<?php include 'views/layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">Kelola Pesanan</h2>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-primary text-white">
                <tr>
                    <th class="p-3 rounded-tl-xl">ID</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Pembayaran</th>
                    <th class="p-3">Bukti</th>
                    <th class="p-3 max-w-xs">Alamat</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 rounded-tr-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php while ($row = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 font-bold text-primary">#<?php echo $row['id_pemesanan']; ?></td>
                    <td class="p-3">
                        <div class="font-bold text-gray-800 truncate w-32" title="<?php echo $row['nama_lengkap']; ?>"><?php echo $row['nama_lengkap']; ?></div>
                    </td>
                    <td class="p-3 text-xs text-gray-600">
                        <?php echo date('d/m/y', strtotime($row['tanggal_pesan'])); ?><br>
                        <?php echo date('H:i', strtotime($row['tanggal_pesan'])); ?>
                    </td>
                    <td class="p-3 font-bold text-secondary">
                        Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?>
                        <div class="text-[10px] text-gray-400 font-normal"><?php echo $row['total_kalori']; ?> kcal</div>
                    </td>
                    <td class="p-3 capitalize text-xs">
                        <?php echo str_replace('_', ' ', $row['metode_pembayaran']); ?>
                    </td>
                    <td class="p-3">
                        <?php if($row['bukti_transfer']): ?>
                            <a href="assets/uploads/<?php echo $row['bukti_transfer']; ?>" target="_blank" class="text-primary underline text-xs flex items-center gap-1">
                                <i data-lucide="image" class="w-4 h-4"></i>
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400 text-xs">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3 text-xs">
                        <div class="truncate w-40" title="<?php echo $row['alamat_pengiriman']; ?>"><?php echo $row['alamat_pengiriman']; ?></div>
                    </td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                            <?php 
                                echo $row['status_pemesanan'] == 'menunggu' ? 'bg-yellow-100 text-yellow-700' : 
                                    ($row['status_pemesanan'] == 'selesai' ? 'bg-green-100 text-green-700' : 
                                    ($row['status_pemesanan'] == 'diproses' ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')); 
                            ?>">
                            <?php echo $row['status_pemesanan']; ?>
                        </span>
                    </td>
                    <td class="p-3 flex gap-1">
                        <?php if($row['status_pemesanan'] == 'menunggu'): ?>
                            <a href="index.php?page=admin&action=update_order_status&id=<?php echo $row['id_pemesanan']; ?>&status=diproses" class="bg-blue-500 text-white p-1.5 rounded hover:bg-blue-600 transition" title="Proses Pesanan">
                                <i data-lucide="loader" class="w-4 h-4"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if($row['status_pemesanan'] == 'diproses'): ?>
                            <a href="index.php?page=admin&action=update_order_status&id=<?php echo $row['id_pemesanan']; ?>&status=selesai" class="bg-green-500 text-white p-1.5 rounded hover:bg-green-600 transition" title="Selesaikan Pesanan">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </a>
                        <?php endif; ?>

                        <?php if($row['status_pemesanan'] != 'selesai' && $row['status_pemesanan'] != 'dibatalkan'): ?>
                            <a href="#" onclick="return confirmDelete('index.php?page=admin&action=update_order_status&id=<?php echo $row['id_pemesanan']; ?>&status=dibatalkan')" class="bg-red-500 text-white p-1.5 rounded hover:bg-red-600 transition" title="Batalkan Pesanan">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
