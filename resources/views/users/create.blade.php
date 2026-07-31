<!DOCTYPE html>
<html>

<head>
    <title>Tambah User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                Tambah User
            </div>

            <div class="card-body">

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="NAMA_USER" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="USERNAME" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="PASSWORD" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="EMAIL" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="NO_HP" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>WhatsApp</label>
                        <input type="text" name="WA" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>PIN</label>
                        <input type="text" name="PIN" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Jenis User</label>
                        <input type="text" name="ID_JENIS_USER" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>
    </div>

</body>

</html>
