    </main>
    
    <footer class="bg-dark text-white py-6 mt-10">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2026 Dapur Mama Catering - Gizi Medis System</p>
            <p class="text-sm text-gray-400 mt-2">Dibuat dengan Algoritma CSP untuk Kesehatan Anda</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        // Check for Session Flash Messages
        <?php if(isset($_SESSION['flash_message'])): ?>
            Swal.fire({
                title: '<?php echo $_SESSION['flash_title'] ?? "Informasi"; ?>',
                text: '<?php echo $_SESSION['flash_message']; ?>',
                icon: '<?php echo $_SESSION['flash_type'] ?? "info"; ?>',
                confirmButtonColor: '#2F6F4E'
            });
            <?php 
            unset($_SESSION['flash_message']); 
            unset($_SESSION['flash_type']); 
            unset($_SESSION['flash_title']);
            ?>
        <?php endif; ?>

        // Global Delete Confirmation
        function confirmDelete(url) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E76F51',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
            return false;
        }
    </script>
</body>
</html>
