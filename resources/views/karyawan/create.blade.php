<!DOCTYPE html>
<html>

<head>
    <title>Tambah Karyawan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container py-4 col-md-6">
    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Tambah Data Karyawan</h4>
        <form action="{{ route('karyawan.store') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" placeholder="Contoh: EMP001" required>
            </div>
            <div class="mb-2">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}">
            </div>
            <button type="submit" class="btn btn-success w-100">Simpan Karyawan</button>
            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</body>

</html>
