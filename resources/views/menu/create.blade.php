<!DOCTYPE html>
<html>

<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="container py-4 col-md-6">
    <div class="card p-4 shadow-sm">
        <h4 class="mb-3">Tambah Menu Baru</h4>
        <form action="{{ route('menus.store') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label>Nama Menu</label>
                <input type="text" name="menu_name" class="form-control" placeholder="Contoh: Log Activity" required>
            </div>
            <div class="mb-2">
                <label>Link / URL</label>
                <input type="text" name="menu_link" class="form-control" placeholder="Contoh: /logs" required>
            </div>
            <div class="mb-3">
                <label>Icon</label>
                <input type="text" name="menu_icon" class="form-control" placeholder="Contoh: activity">
            </div>
            <button type="submit" class="btn btn-success w-100">Simpan Menu</button>
            <a href="{{ route('menus.index') }}" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
    </div>
</body>

</html>
