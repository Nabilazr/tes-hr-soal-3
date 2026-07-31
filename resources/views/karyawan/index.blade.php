<!DOCTYPE html>
<html>

<head>
    <title>Data Karyawan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container py-4">
    <div class="mb-3">
        <a href="{{ route('users.index') }}" class="btn btn-outline-dark btn-sm">👥 User</a>
        <a href="{{ route('menus.index') }}" class="btn btn-outline-dark btn-sm">📜 Menu</a>
        <a href="{{ route('karyawan.index') }}" class="btn btn-dark btn-sm">💼 Karyawan</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Karyawan</h3>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary">+ Tambah Karyawan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Karyawan</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            @forelse($karyawans as $key => $k)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td><span class="badge bg-primary">{{ $k->nip }}</span></td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->tanggal_masuk }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
