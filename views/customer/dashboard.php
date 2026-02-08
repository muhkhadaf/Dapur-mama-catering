<?php include 'views/layouts/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-xl shadow-lg border-t-4 border-primary">
        <h2 class="text-2xl font-bold text-primary mb-6 flex items-center gap-2">
            <i data-lucide="calculator"></i> Kalkulator Menu Catering
        </h2>
        
        <p class="mb-6 text-gray-600">
            Masukkan data kesehatan Anda saat ini untuk mendapatkan rekomendasi menu yang paling sesuai. 
            Sistem kami akan menghitung kebutuhan kalori dan memfilter menu berdasarkan kondisi Anda.
        </p>

        <form action="index.php?page=dashboard&action=recommendation" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Personal Data -->
            <div>
                <label class="block text-gray-700 mb-1 font-medium">Umur (tahun)</label>
                <input type="number" name="umur" required class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" placeholder="Contoh: 25">
            </div>
            
            <div>
                <label class="block text-gray-700 mb-1 font-medium">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Berat Badan (kg)</label>
                <input type="number" step="0.1" name="berat_badan" required class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" placeholder="Contoh: 60">
            </div>

            <div>
                <label class="block text-gray-700 mb-1 font-medium">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" name="tinggi_badan" required class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none" placeholder="Contoh: 170">
            </div>

            <!-- Activity -->
            <div class="md:col-span-2">
                <label class="block text-gray-700 mb-1 font-medium">Tingkat Aktivitas</label>
                <select name="tingkat_aktivitas" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none">
                    <option value="sedentary">Sedentary (Jarang olahraga/kerja duduk)</option>
                    <option value="ringan">Ringan (Olahraga 1-3 hari/minggu)</option>
                    <option value="sedang">Sedang (Olahraga 3-5 hari/minggu)</option>
                    <option value="berat">Berat (Olahraga 6-7 hari/minggu)</option>
                    <option value="atlet">Ekstra Berat (Fisik berat/Atlet)</option>
                </select>
            </div>

            <!-- Medical -->
            <div class="md:col-span-2 bg-green-50 p-6 rounded-lg border border-green-100">
                <h3 class="font-bold text-primary mb-4 flex items-center gap-2"><i data-lucide="stethoscope"></i> Kondisi Medis & Preferensi</h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2 font-medium">Kondisi Medis Utama</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <label class="cursor-pointer border p-3 rounded-lg hover:bg-green-100 has-[:checked]:bg-primary has-[:checked]:text-white transition">
                            <input type="radio" name="kondisi_medis" value="tidak_ada" checked class="hidden">
                            <span class="block text-center text-sm font-semibold">Normal</span>
                        </label>
                        <label class="cursor-pointer border p-3 rounded-lg hover:bg-green-100 has-[:checked]:bg-primary has-[:checked]:text-white transition">
                            <input type="radio" name="kondisi_medis" value="diabetes" class="hidden">
                            <span class="block text-center text-sm font-semibold">Diabetes</span>
                        </label>
                        <label class="cursor-pointer border p-3 rounded-lg hover:bg-green-100 has-[:checked]:bg-primary has-[:checked]:text-white transition">
                            <input type="radio" name="kondisi_medis" value="hipertensi" class="hidden">
                            <span class="block text-center text-sm font-semibold">Hipertensi</span>
                        </label>
                        <label class="cursor-pointer border p-3 rounded-lg hover:bg-green-100 has-[:checked]:bg-primary has-[:checked]:text-white transition">
                            <input type="radio" name="kondisi_medis" value="diet_ketat" class="hidden">
                            <span class="block text-center text-sm font-semibold">Diet Ketat</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-gray-700 mb-1 font-medium">Alergi Makanan</label>
                    <input type="text" name="alergi" placeholder="Contoh: kacang, seafood, telur" class="w-full border p-2 rounded-lg focus:ring-2 focus:ring-primary focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">Pisahkan dengan koma. Kosongkan jika tidak ada.</p>
                </div>
            </div>

            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-secondary text-white py-3 rounded-lg font-bold text-lg hover:bg-orange-600 transition shadow-lg flex justify-center items-center gap-2">
                    <i data-lucide="search"></i> Cari Menu Rekomendasi
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
