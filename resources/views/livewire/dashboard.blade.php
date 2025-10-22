<div class="container py-5">
    <h2>Bienvenido, {{ auth()->user()->name }}</h2>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger mt-3">Cerrar sesión</button>
    </form>
</div>
