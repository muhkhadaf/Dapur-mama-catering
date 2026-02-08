<?php include 'views/layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-dark">Daftar Menu Catering</h2>
        <a href="index.php?page=admin&action=add_menu" class="bg-primary text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-green-700 transition">
            <i data-lucide="plus"></i> Tambah Menu
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-bold text-gray-600">Nama Menu</th>
                    <th class="p-4 font-bold text-gray-600">Kategori</th>
                    <th class="p-4 font-bold text-gray-600">Kalori</th>
                    <th class="p-4 font-bold text-gray-600">Gula/Garam</th>
                    <th class="p-4 font-bold text-gray-600">Alergen</th>
                    <th class="p-4 font-bold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php while ($row = $menus->fetch(PDO::FETCH_ASSOC)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-4 font-medium"><?php echo $row['nama_menu']; ?></td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded text-xs font-bold 
                            <?php 
                                echo $row['kategori_menu'] == 'sarapan' ? 'bg-yellow-100 text-yellow-700' : 
                                    ($row['kategori_menu'] == 'makan_siang' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700'); 
                            ?>">
                            <?php echo $row['kategori_menu']; ?>
                        </span>
                    </td>
                    <td class="p-4"><?php echo $row['kalori']; ?> kcal</td>
                    <td class="p-4 text-sm">
                        <div class="flex flex-col">
                            <span>Gula: <?php echo $row['gula']; ?>g</span>
                            <span>Garam: <?php echo $row['garam']; ?>g</span>
                        </div>
                    </td>
                    <td class="p-4 text-red-500 text-sm"><?php echo $row['alergen'] ?: '-'; ?></td>
                    <td class="p-4 flex gap-2">
                        <a href="index.php?page=admin&action=edit_menu&id=<?php echo $row['id_menu']; ?>" class="text-blue-500 hover:text-blue-700"><i data-lucide="edit-2" class="w-5 h-5"></i></a>
                        <a href="index.php?page=admin&action=delete_menu&id=<?php echo $row['id_menu']; ?>" onclick="return confirm('Yakin hapus menu ini?')" class="text-red-500 hover:text-red-700"><i data-lucide="trash-2" class="w-5 h-5"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/layouts/footer.php'; ?>
