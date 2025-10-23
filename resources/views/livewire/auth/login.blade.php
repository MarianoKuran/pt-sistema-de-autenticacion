<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 400px;">
        <h4 class="mb-3 text-center">Iniciar sesión</h4>

        <div x-data="{ showError: false, message: '' }" x-on:login-error.window="message = $event.detail.message; showError = true; setTimeout(() => showError = false, 3000);">
            <template x-if="showError">
                <div class="alert alert-danger mt-2" x-text="message"></div>
            </template>
        </div>
        <div wire:ignore id="success-alert" class="alert alert-success mt-2 d-none"></div>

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
                <span wire:loading.remove>Ingresar</span>
                <span wire:loading>Procesando...</span>
            </button>

            <div x-data>
                <p class="text-center mb-0 mt-4">
                    ¿No tenés una cuenta?
                    <a href="#" @click.prevent="window.location.href = '{{ route('register') }}'">Regístrate</a>
                </p>
            </div>
            <div x-data>
                <p class="text-center mb-0 mt-4">
                    <a href="#" @click.prevent="window.location.href = '{{ route('forgot.password') }}'">Olvidé mi contraseña</a>
                </p>
            </div>
        </form>
    </div>

    <script>
        window.addEventListener('user-logged-in', event => {
            const alertBox = document.getElementById('success-alert');
            if (!alertBox) return;

            alertBox.innerText = event.detail.message;
            alertBox.classList.toggle('d-none', false);

            console.log(document.getElementById('success-alert'));
            
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 800);
        });
    </script>
</div>
