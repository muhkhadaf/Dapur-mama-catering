<?php include 'views/layouts/header.php'; ?>

<div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-2">
        <i data-lucide="heart-pulse"></i> Lengkapi Data Kesehatan Anda
    </h2>
    
    <p class="mb-6 text-gray-600">
        Agar sistem CSP dapat merekomendasikan menu yang tepat, mohon isi data berikut dengan jujur.
    </p>

    <form action="index.php?page=dashboard&action=profile" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Personal Data -->
        <div>
            <label class="block text-gray-700 mb-1">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?php echo $profile['tanggal_lahir'] ?? ''; ?>" required class="w-full border p-2 rounded-lg">
        </div>
        
        <div>
            <label class="block text-gray-700 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="w-full border p-2 rounded-lg" required>
                <option value="L" <?php echo ($profile['jenis_kelamin'] ?? '') == 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="P" <?php echo ($profile['jenis_kelamin'] ?? '') == 'P' ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Berat Badan (kg)</label>
            <input type="number" step="0.1" name="berat_badan" value="<?php echo $profile['berat_badan'] ?? ''; ?>" required class="w-full border p-2 rounded-lg">
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Tinggi Badan (cm)</label>
            <input type="number" step="0.1" name="tinggi_badan" value="<?php echo $profile['tinggi_badan'] ?? ''; ?>" required class="w-full border p-2 rounded-lg">
        </div>

        <!-- Activity -->
        <div class="md:col-span-2">
            <label class="block text-gray-700 mb-1">Tingkat Aktivitas</label>
            <select name="tingkat_aktivitas" class="w-full border p-2 rounded-lg">
                <option value="sedentary">Sedentary (Jarang olahraga)</option>
                <option value="ringan">Ringan (Olahraga 1-3 hari/minggu)</option>
                <option value="sedang">Sedang (Olahraga 3-5 hari/minggu)</option>
                <option value="berat">Berat (Olahraga 6-7 hari/minggu)</option>
            </select>
        </div>

        <!-- Medical -->
        <div class="md:col-span-2 bg-cream p-4 rounded-lg border border-secondary">
            <h3 class="font-bold text-dark mb-4">Kondisi Medis & Preferensi</h3>
            
            <label class="block text-gray-700 mb-1">Kondisi Medis Utama</label>
            <select name="kondisi_medis" class="w-full border p-2 rounded-lg mb-4">
                <option value="tidak_ada">Tidak Ada (Normal)</option>
                <option value="diabetes">Diabetes (Gula Rendah)</option>
                <option value="hipertensi">Hipertensi (Garam Rendah)</option>
                <option value="diet_ketat">Diet Ketat (Defisit Kalori)</option>
            </select>

            <label class="block text-gray-700 mb-1">Alergi Makanan (pisahkan dengan koma)</label>
            <input type="text" name="alergi" value="<?php echo $profile['alergi'] ?? ''; ?>" placeholder="Contoh: kacang, seafood, telur" class="w-full border p-2 rounded-lg">
            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ada.</p>
        </div>

        <div class="md:col-span-2">
            <button type="submit" class="w-full bg-primary text-white py-3 rounded-lg font-bold text-lg hover:bg-green-700 transition shadow-lg">
                Simpan & Dapatkan Rekomendasi Menu
            </button>
        </div>
    </form>
</div>

<?php include 'views/layouts/footer.php'; ?>
