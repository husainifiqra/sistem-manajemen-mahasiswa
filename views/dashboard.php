<?php include 'layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Selamat Datang di Sistem Manajemen Mahasiswa</h5>
                <p class="card-text">
                    Aplikasi ini digunakan untuk mengelola data mahasiswa dan jurusan.
                    Anda dapat menambah, mengedit, dan menghapus data melalui menu yang tersedia.
                </p>
                <div class="mt-4">
                    <a href="index.php?page=mahasiswa" class="btn btn-primary me-2">
                        <i class="bi bi-people me-1"></i> Kelola Mahasiswa
                    </a>
                    <a href="index.php?page=jurusan" class="btn btn-success">
                        <i class="bi bi-book me-1"></i> Kelola Jurusan
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Statistik</h5>
                <div class="row mt-3">
                    <div class="col-6 text-center">
                        <div class="p-3 border rounded">
                            <h3><?= $total_mahasiswa ?? 0 ?></h3>
                            <p class="mb-0">Total Mahasiswa</p>
                        </div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="p-3 border rounded">
                            <h3><?= $total_jurusan ?? 0 ?></h3>
                            <p class="mb-0">Total Jurusan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
