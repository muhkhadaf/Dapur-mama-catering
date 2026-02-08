<?php include 'views/layouts/header.php'; ?>

<div class="text-center mt-16 max-w-2xl mx-auto">
    <h1 class="text-5xl font-bold text-primary mb-6">Sehat Itu Pilihan,<br>Enak Itu Pasti!</h1>
    <p class="text-xl text-gray-600 mb-8">
        Dapur Mama Catering menghadirkan solusi makan sehat berbasis 
        <span class="font-bold text-secondary">Medical Nutrition Therapy</span>. 
        Algoritma cerdas kami menyesuaikan menu dengan kebutuhan tubuh Anda.
    </p>
    
    <div class="flex justify-center gap-4">
        <a href="index.php?page=auth&action=login" class="bg-primary text-white px-8 py-3 rounded-full font-bold text-lg hover:bg-green-700 transition shadow-lg">
            Pesan Sekarang
        </a>
        <a href="#about" class="bg-white text-primary border-2 border-primary px-8 py-3 rounded-full font-bold text-lg hover:bg-green-50 transition">
            Pelajari Lebih Lanjut
        </a>
    </div>

    <!-- Feature Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 text-left">
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="bg-green-100 w-12 h-12 rounded-full flex items-center justify-center text-primary mb-4">
                <i data-lucide="activity"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Sesuai Kondisi Medis</h3>
            <p class="text-gray-500 text-sm">Menu disesuaikan untuk Diabetes, Hipertensi, dan Diet Khusus lainnya.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="bg-orange-100 w-12 h-12 rounded-full flex items-center justify-center text-orange-600 mb-4">
                <i data-lucide="calculator"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Hitungan Kalori Tepat</h3>
            <p class="text-gray-500 text-sm">Kami menghitung BMR dan aktivitas Anda untuk porsi yang pas.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="bg-blue-100 w-12 h-12 rounded-full flex items-center justify-center text-blue-600 mb-4">
                <i data-lucide="chef-hat"></i>
            </div>
            <h3 class="font-bold text-lg mb-2">Masakan Rumahan</h3>
            <p class="text-gray-500 text-sm">Rasa otentik dapur mama dengan bahan-bahan segar pilihan.</p>
        </div>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
