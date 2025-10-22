<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 400px;">
        <h4 class="mb-3 text-center">Iniciar sesión</h4>

        @if ($errorMessage)
            <div class="alert alert-danger py-2">
                {{ $errorMessage }}
            </div>
        @endif

        <form wire:submit.prevent="login">
            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <input wire:model.defer="email" type="email" class="form-control" id="email" placeholder="tu@email.com">
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input wire:model.defer="password" type="password" class="form-control" id="password" placeholder="********">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-check mb-3">
                <input wire:model="remember" type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Ingresar
            </button>

            <div x-data>
                <p class="text-center mb-0 mt-4">
                    ¿No tenés una cuenta?
                    <a href="#" @click.prevent="window.location.href = '{{ route('register') }}'">Regístrate</a>
                </p>
            </div>
        </form>
    </div>
</div>
