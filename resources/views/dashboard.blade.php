<h2>Dashboard</h2>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button>Logout</button>
</form>
