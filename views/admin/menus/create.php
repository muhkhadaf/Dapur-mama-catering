<?php include 'views/layouts/header.php'; ?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg mt-8">
    <h2 class="text-2xl font-bold text-dark mb-6">Tambah Menu Baru</h2>

    <?php if(isset($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="index.php?page=admin&action=add_menu" method="POST" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="nama_menu" required class="w-full border p-2 rounded-lg">
            </div>
            
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Kategori</label>
                <select name="kategori_menu" class="w-full border p-2 rounded-lg">
                    <option value="sarapan">Sarapan</option>
                    <option value="makan_siang">Makan Siang</option>
                    <option value="makan_malam">Makan Malam</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" required class="w-full border p-2 rounded-lg" placeholder="15000">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Kalori (kcal)</label>
                <input type="number" step="0.01" name="kalori" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Protein (g)</label>
                <input type="number" step="0.01" name="protein" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Lemak (g)</label>
                <input type="number" step="0.01" name="lemak" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Karbohidrat (g)</label>
                <input type="number" step="0.01" name="karbohidrat" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Gula (g)</label>
                <input type="number" step="0.01" name="gula" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Garam (g)</label>
                <input type="number" step="0.01" name="garam" required class="w-full border p-2 rounded-lg">
            </div>
            
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Alergen (opsional)</label>
                <input type="text" name="alergen" placeholder="Contoh: kacang, seafood" class="w-full border p-2 rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="index.php?page=admin&action=menus" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-green-700">Simpan Menu</button>
        </div>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>
