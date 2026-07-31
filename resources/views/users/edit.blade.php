<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                Edit User
            </div>

            <div class="card-body">

                <form action="{{ route('users.update', $user->ID_USER) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Nama User</label>
                        <input type="text" name="NAMA_USER" class="form-control" value="{{ $user->NAMA_USER }}">
                    </div>

                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="USERNAME" class="form-control" value="{{ $user->USERNAME }}">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="EMAIL" class="form-control" value="{{ $user->EMAIL }}">
                    </div>

                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" name="NO_HP" class="form-control" value="{{ $user->NO_HP }}">
                    </div>

                    <div class="mb-3">
                        <label>WhatsApp</label>
                        <input type="text" name="WA" class="form-control" value="{{ $user->WA }}">
                    </div>

                    <div class="mb-3">
                        <label>PIN</label>
                        <input type="text" name="PIN" class="form-control" value="{{ $user->PIN }}">
                    </div>

                    <div class="mb-3">
                        <label>Jenis User</label>
                        <input type="text" name="ID_JENIS_USER" class="form-control"
                            value="{{ $user->ID_JENIS_USER }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>

                </form>

            </div>
        </div>
    </div>

</body>

</html>
