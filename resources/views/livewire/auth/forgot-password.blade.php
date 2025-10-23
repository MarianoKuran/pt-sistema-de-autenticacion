<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 400px;">
        <h4 class="mb-3 text-center">Recuperar Contraseña</h4>

        <div x-data="{ showMessage: false, message: '' }"
             x-init="$watch('message', value => showMessage = value !== '')">
            <template x-if="showMessage">
                <div class="alert alert-success mt-2" x-text="message"></div>
            </template>
        </div>


        @if ($isSended)
            <div wire:ignore id="error-alert" class="alert alert-danger mt-2 d-none"></div>

            <div class="mb-3">
                <label for="code" class="form-label">Código</label>
                <input wire:model.defer="code" type="text" id="code" class="form-control" placeholder="123456 para continuar...">
                @error('code') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <span wire:click="redirectResetPassword">Confirmar</span>
            </button>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}">Volver al inicio de sesión</a>
            </div>
        @else
            <form wire:submit.prevent="sendResetLink">
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input wire:model.defer="email" type="email" class="form-control" id="email" placeholder="tu@email.com">
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <span wire:loading.remove>Enviar enlace</span>
                    <span wire:loading>Enviando código...</span>
                </button>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}">Volver al inicio de sesión</a>
                </div>
            </form>
        @endif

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
