<?php include 'views/layouts/header.php'; ?>

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg mt-8">
    <h2 class="text-2xl font-bold text-dark mb-6">Edit Menu</h2>

    <?php if(isset($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="index.php?page=admin&action=edit_menu&id=<?php echo $menu['id_menu']; ?>" method="POST" class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Nama Menu</label>
                <input type="text" name="nama_menu" value="<?php echo $menu['nama_menu']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Kategori</label>
                <select name="kategori_menu" class="w-full border p-2 rounded-lg">
                    <option value="sarapan" <?php echo $menu['kategori_menu'] == 'sarapan' ? 'selected' : ''; ?>>Sarapan</option>
                    <option value="makan_siang" <?php echo $menu['kategori_menu'] == 'makan_siang' ? 'selected' : ''; ?>>Makan Siang</option>
                    <option value="makan_malam" <?php echo $menu['kategori_menu'] == 'makan_malam' ? 'selected' : ''; ?>>Makan Malam</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" value="<?php echo $menu['harga']; ?>" required class="w-full border p-2 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 mb-1">Kalori (kcal)</label>
                <input type="number" step="0.01" name="kalori" value="<?php echo $menu['kalori']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Protein (g)</label>
                <input type="number" step="0.01" name="protein" value="<?php echo $menu['protein']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Lemak (g)</label>
                <input type="number" step="0.01" name="lemak" value="<?php echo $menu['lemak']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Karbohidrat (g)</label>
                <input type="number" step="0.01" name="karbohidrat" value="<?php echo $menu['karbohidrat']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Gula (g)</label>
                <input type="number" step="0.01" name="gula" value="<?php echo $menu['gula']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            <div>
                <label class="block text-gray-700 mb-1">Garam (g)</label>
                <input type="number" step="0.01" name="garam" value="<?php echo $menu['garam']; ?>" required class="w-full border p-2 rounded-lg">
            </div>
            
            <div class="col-span-2">
                <label class="block text-gray-700 mb-1">Alergen (opsional)</label>
                <input type="text" name="alergen" value="<?php echo $menu['alergen']; ?>" class="w-full border p-2 rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6">
            <a href="index.php?page=admin&action=menus" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Batal</a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-green-700">Update Menu</button>
        </div>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>
