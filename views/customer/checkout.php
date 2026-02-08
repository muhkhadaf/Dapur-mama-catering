<?php include 'views/layouts/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-dark mb-6">Konfirmasi & Checkout Pesanan</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Order Summary -->
        <div class="bg-white p-6 rounded-xl shadow-lg h-fit">
            <h3 class="text-xl font-bold text-primary mb-4 border-b pb-2">Ringkasan Pesanan</h3>
            
            <div class="space-y-4 mb-4">
                <?php foreach($order_menus as $time => $menu): ?>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-bold text-gray-800"><?php echo $menu['nama_menu']; ?></p>
                        <p class="text-xs text-gray-500 capitalize"><?php echo $time; ?> </p>
                    </div>
                    <div class="font-bold text-secondary">
                        Rp <?php echo number_format($menu['harga'], 0, ',', '.'); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="border-t pt-4 flex justify-between items-center text-lg font-bold">
                <span>Total Harga</span>
                <span class="text-primary">Rp <?php echo number_format($total_price, 0, ',', '.'); ?></span>
            </div>
            
            <div class="mt-2 text-sm text-gray-500">
                Total Kalori: <?php echo $total_calories; ?> kcal
            </div>
        </div>

        <!-- Checkout Form -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h3 class="text-xl font-bold text-primary mb-4 border-b pb-2">Data Pengiriman & Pembayaran</h3>
            
            <form action="index.php?page=dashboard&action=process_checkout" method="POST" enctype="multipart/form-data" class="space-y-4">
                <!-- Data Passing -->
                <input type="hidden" name="total_calories" value="<?php echo $total_calories; ?>">
                <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                <?php foreach($menu_ids as $time => $id): ?>
                    <input type="hidden" name="menus[<?php echo $time; ?>]" value="<?php echo $id; ?>">
                <?php endforeach; ?>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Alamat Pengiriman Lengkap</label>
                    <textarea name="alamat_pengiriman" rows="3" required class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary"></textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-1">Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="payment_method" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary" onchange="toggleProof(this.value)">
                        <option value="transfer_bca">Transfer Bank BCA</option>
                        <option value="transfer_mandiri">Transfer Bank Mandiri</option>
                        <option value="cod">Cash on Delivery (COD)</option>
                    </select>
                    <p class="text-xs text-gray-500 mt-1" id="bank_info">No. Rek BCA: 1234567890 a/n Dapur Mama</p>
                </div>

                <div id="proof_upload">
                    <label class="block text-gray-700 font-medium mb-1">Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" accept="image/*" class="w-full border p-2 rounded-lg">
                    <p class="text-xs text-red-500 mt-1">Format: JPG, PNG. Maks 2MB.</p>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-bold text-lg hover:bg-green-700 transition shadow mt-4">
                    Bayar & Selesaikan Pesanan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleProof(method) {
    const proofDiv = document.getElementById('proof_upload');
    const bankInfo = document.getElementById('bank_info');
    
    if (method === 'cod') {
        proofDiv.style.display = 'none';
        bankInfo.innerText = 'Bayar tunai saat kurir tiba.';
    } else {
        proofDiv.style.display = 'block';
        if(method === 'transfer_bca') bankInfo.innerText = 'No. Rek BCA: 1234567890 a/n Dapur Mama';
        else if(method === 'transfer_mandiri') bankInfo.innerText = 'No. Rek Mandiri: 0987654321 a/n Dapur Mama';
    }
}
</script>

<?php include 'views/layouts/footer.php'; ?>
