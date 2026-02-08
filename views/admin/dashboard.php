<?php include 'views/layouts/header.php'; ?>

                <i data-lucide="clipboard-list"></i> Kelola Pesanan
            </a>
        </nav>
    </div>

    <!-- Content -->
    <div class="flex-1 p-8">
        <h1 class="text-3xl font-bold text-dark mb-6">Dashboard Admin</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-primary">
                <h3 class="text-lg font-bold">Kelola Data Menu</h3>
                <p class="text-gray-500 mb-4">Tambah, edit, atau hapus menu catering.</p>
                <a href="index.php?page=admin&action=menus" class="text-primary font-bold hover:underline">Lihat Semua Menu &rarr;</a>
            </div>
            
            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-secondary">
                <h3 class="text-lg font-bold">Pesanan Masuk</h3>
                <p class="text-gray-500 mb-4">Cek pesanan baru dari pelanggan.</p>
                <a href="index.php?page=admin&action=orders" class="text-secondary font-bold hover:underline">Lihat Pesanan &rarr;</a>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
