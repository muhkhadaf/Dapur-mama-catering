<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Gizi Medis</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2F6F4E', // Hijau Sehat
                        secondary: '#F4A261', // Oranye Lembut
                        accent: '#E76F51', // Merah Tomat
                        cream: '#FFF8F0', // Putih Cream
                        dark: '#3A2D28',
                        gray: '#6B7280'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FFF8F0; color: #3A2D28; }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navbar -->
    <nav class="bg-primary text-white shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold flex items-center gap-2">
                <i data-lucide="leaf"></i> Dapur Mama Catering
            </a>
            <div class="space-x-4 flex items-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-sm opacity-90 hidden md:inline">Halo, <?php echo $_SESSION['name']; ?></span>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <!-- Admin Menu -->
                        <a href="index.php?page=admin" class="hover:text-secondary transition" title="Admin Dashboard"><i data-lucide="layout-dashboard" class="w-5 h-5"></i></a>
                        <a href="index.php?page=admin&action=orders" class="hover:text-secondary transition" title="Kelola Pesanan"><i data-lucide="clipboard-list" class="w-5 h-5"></i></a>
                    <?php else: ?>
                        <!-- Customer Menu -->
                        <a href="index.php?page=dashboard" class="hover:text-secondary transition" title="Dashboard"><i data-lucide="layout-dashboard" class="w-5 h-5"></i></a>
                        <a href="index.php?page=dashboard&action=history" class="hover:text-secondary transition" title="Riwayat Pesanan"><i data-lucide="history" class="w-5 h-5"></i></a>
                    <?php endif; ?>

                    <a href="index.php?page=auth&action=logout" class="bg-accent px-4 py-2 rounded-lg hover:bg-red-600 transition flex items-center gap-1"><i data-lucide="log-out" class="w-4 h-4"></i> Logout</a>
                <?php else: ?>
                    <a href="index.php?page=auth&action=login" class="hover:text-secondary transition">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main class="flex-grow container mx-auto px-6 py-8">
