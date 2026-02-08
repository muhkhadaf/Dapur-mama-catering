<?php include 'views/layouts/header.php'; ?>

<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-lg mt-10 border-t-4 border-red-500">
    <h2 class="text-3xl font-bold text-red-700 mb-6 text-center">Register Admin (Test)</h2>
    
    <?php if(isset($error)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="index.php?page=auth&action=registerAdmin" method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 font-medium mb-1">Nama Lengkap</label>
            <div class="relative">
                <i data-lucide="user-cog" class="absolute left-3 top-3 text-red-400 w-5 h-5"></i>
                <input type="text" name="name" required class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
        </div>

        <div>
            <label class="block text-gray-700 font-medium mb-1">Email</label>
            <div class="relative">
                <i data-lucide="mail" class="absolute left-3 top-3 text-red-400 w-5 h-5"></i>
                <input type="email" name="email" required class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 font-medium mb-1">Password</label>
            <div class="relative">
                <i data-lucide="lock" class="absolute left-3 top-3 text-red-400 w-5 h-5"></i>
                <input type="password" name="password" required class="w-full pl-10 pr-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>
        </div>

        <button type="submit" class="w-full bg-red-600 text-white py-2 rounded-lg font-bold hover:bg-red-700 transition lg:text-lg">
            Daftar Sebagai Admin
        </button>
    </form>
    
    <p class="mt-4 text-center text-sm text-gray-600">
        <a href="index.php?page=auth&action=login" class="text-gray-500 hover:underline">Kembali ke Login</a>
    </p>
</div>

<?php include 'views/layouts/footer.php'; ?>
