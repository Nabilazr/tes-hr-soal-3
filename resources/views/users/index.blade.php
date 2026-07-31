<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Tambah User</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Username</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    @foreach ($users as $u)
        <tr>
            <td>{{ $u->ID_USER }}</td>
            <td>{{ $u->NAMA_USER }}</td>
            <td>{{ $u->USERNAME }}</td>
            <td>{{ $u->EMAIL }}</td>
            <td>
                <a href="{{ route('users.edit', $u->ID_USER) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('users.destroy', $u->ID_USER) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach

</table>
