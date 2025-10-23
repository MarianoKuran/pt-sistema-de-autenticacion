<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 400px;">
        <h4 class="mb-3 text-center">Reiniciar Contraseña</h4>

        <form wire:submit.prevent="submit">
            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <input wire:model.defer="password" type="password" class="form-control" id="password" placeholder="********">
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                <input wire:model.defer="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="********">
            </div>
            
            <button type="submit" class="btn btn-primary w-100">
                <span wire:loading.remove>Confirmar</span>
                <span wire:loading>Procesando...</span>
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Volver al inicio de sesión</a>
            </div>
        </form>

    </div>
</div>

@script
    <script>
        $wire.on('invalid-code', event => {
            const alertBox = document.getElementById('error-alert');
            if (!alertBox) return;

            alertBox.innerText = event.message;
            alertBox.classList.toggle('d-none', false);
        });
    </script>
@endscript