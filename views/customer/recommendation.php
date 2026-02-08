<?php include 'views/layouts/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold text-dark">Rekomendasi Menu Harian</h2>
        <a href="index.php?page=dashboard" class="text-primary underline text-sm flex items-center gap-1"><i data-lucide="refresh-cw" class="w-4 h-4"></i> Hitung Ulang</a>
    </div>

    <?php if(!$recommendation): ?>
        <div class="bg-red-100 border-l-4 border-red-500 p-6 rounded-r shadow-md">
            <h3 class="font-bold text-red-700 text-lg">Maaf, Tidak Ditemukan Kombinasi Valid</h3>
            <p class="text-red-600 mt-2">
                Berdasarkan batasan kalori dan pantangan alergi Anda, sistem CSP kami tidak dapat menemukan kombinasi menu yang tepat. 
                <br>Mohon coba longgarkan batasan atau hubungi admin.
            </p>
        </div>
    <?php else: ?>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Summary Card -->
            <div class="bg-white p-6 rounded-xl shadow-md border-t-4 border-secondary col-span-3">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold text-dark mb-1">Total Kalori Harian</h3>
                        <p class="text-gray-500">Target Anda sesuai BMR & Aktivitas</p>
                    </div>
                    <div class="text-4xl font-bold text-primary">
                        <?php echo number_format($recommendation['total_calories'], 0); ?> <span class="text-lg text-gray-400">kcal</span>
                    </div>
                </div>
            </div>

            <!-- Menu Cards -->
            <?php 
            $labels = ['sarapan' => 'Pagi', 'makan_siang' => 'Siang', 'makan_malam' => 'Malam'];
            $icons = ['sarapan' => 'coffee', 'makan_siang' => 'sun', 'makan_malam' => 'moon'];
            
            foreach($recommendation['menu'] as $time => $menu): 
            ?>
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                <div class="bg-primary p-4 flex justify-between items-center text-white">
                    <span class="font-bold uppercase tracking-wider"><?php echo $labels[$time]; ?></span>
                    <i data-lucide="<?php echo $icons[$time]; ?>"></i>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-dark mb-2"><?php echo $menu['nama_menu']; ?></h4>
                    <div class="text-sm text-gray-500 mb-4 flex gap-4">
                        <span class="flex items-center gap-1"><i data-lucide="flame" class="w-4 h-4 text-orange-500"></i> <?php echo $menu['kalori']; ?> kcal</span>
                        <span class="flex items-center gap-1"><i data-lucide="wheat" class="w-4 h-4 text-yellow-500"></i> <?php echo $menu['karbohidrat']; ?>g CH</span>
                    </div>
                    
                    <div class="border-t pt-4">
                        <h5 class="text-xs font-bold text-gray-400 uppercase mb-2">Nutrisi Detail</h5>
                        <div class="grid grid-cols-2 gap-y-2 text-sm">
                            <div>Protein: <span class="font-semibold"><?php echo $menu['protein']; ?>g</span></div>
                            <div>Lemak: <span class="font-semibold"><?php echo $menu['lemak']; ?>g</span></div>
                            <div class="<?php echo ($profile['kondisi_medis'] == 'diabetes') ? 'text-red-500 font-bold' : ''; ?>">Gula: <?php echo $menu['gula']; ?>g</div>
                            <div class="<?php echo ($profile['kondisi_medis'] == 'hipertensi') ? 'text-red-500 font-bold' : ''; ?>">Garam: <?php echo $menu['garam']; ?>g</div>
                        </div>
                    </div>
                    
                    <?php if($menu['alergen']): ?>
                    <div class="mt-4 bg-red-50 text-red-600 text-xs px-2 py-1 rounded inline-block">
                        ⚠️ Mengandung: <?php echo $menu['alergen']; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center">
            <form action="index.php?page=dashboard&action=checkout" method="POST">
                <input type="hidden" name="total_calories" value="<?php echo $recommendation['total_calories']; ?>">
                <?php foreach($recommendation['menu'] as $time => $menu): ?>
                    <input type="hidden" name="menus[<?php echo $time; ?>]" value="<?php echo $menu['id_menu']; ?>">
                <?php endforeach; ?>
                
                <button type="submit" class="bg-secondary text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-orange-600 transition shadow-lg flex items-center gap-2 mx-auto">
                    <i data-lucide="check-circle"></i> Pesan Paket Ini Sekarang
                </button>
            </form>
            <p class="text-sm text-gray-500 mt-2">Pesanan akan diproses oleh admin catering.</p>
        </div>

    <?php endif; ?>
</div>

<?php include 'views/layouts/footer.php'; ?>
