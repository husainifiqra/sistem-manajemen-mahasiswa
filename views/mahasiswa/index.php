<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Data Mahasiswa</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="index.php?page=mahasiswa&action=create" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Umur</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while ($row = $result->fetch(PDO::FETCH_ASSOC)): 
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td><?= htmlspecialchars($row['nama_jurusan']) ?></td>
                <td><?= htmlspecialchars($row['umur']) ?> tahun</td>
                <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                <td>
                    <a href="index.php?page=mahasiswa&action=edit&id=<?= $row['id'] ?>" 
                       class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-danger" 
                            onclick="confirmDelete(<?= $row['id'] ?>)" title="Hapus">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if ($result->rowCount() == 0): ?>
            <tr>
                <td colspan="6" class="text-center">Tidak ada data</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        window.location.href = 'index.php?page=mahasiswa&action=delete&id=' + id;
    }
}
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
