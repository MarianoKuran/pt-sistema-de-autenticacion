<div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow-sm p-4" style="width: 400px;">
        <h4 class="mb-3 text-center">Crear cuenta</h4>

        <div wire:ignore id="error-alert" class="alert alert-danger mt-2 d-none"></div>
        <div wire:ignore id="success-alert" class="alert alert-success mt-2 d-none"></div>

        <div id="recaptcha-token-container">
            <input wire:model="recaptcha_token" type="hidden" id="recaptcha_token">
        </div>

        <form id="register-form">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre completo</label>
                <input wire:model.defer="name" type="text" class="form-control" id="name" placeholder="Tu nombre">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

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

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                <input wire:model.defer="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="********">
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <span wire:loading.remove>Registrarme</span>
                <span wire:loading>Procesando...</span>
            </button>

            <div x-data>
                <p class="text-center mb-0">
                    ¿Ya tenés cuenta?
                    <a href="#" @click.prevent="window.location.href = '{{ route('login') }}'">
                        Iniciar sesión
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>

@script
    <script>
        document.getElementById('register-form').addEventListener('submit', function(e) {
            e.preventDefault();

            grecaptcha.ready(function() {
                grecaptcha.execute("{{ config('google.recaptcha.site_key') }}", {action: 'register'}).then(function(token) {
                    $wire.set('recaptcha_token', token);
                    $wire.dispatch('submitRegister');
                }).catch(function(error) {
                    let alertBox = document.getElementById('error-alert');
                    if (!alertBox) return;
                    alertBox.innerText = 'Error al obtener el token de reCAPTCHA';
                    alertBox.classList.toggle('d-none', false);
                });
            });
        });

        $wire.on('user-registered', event => {
            let alertBox = document.getElementById('success-alert');
            if (!alertBox) return;

            alertBox.innerText = event.message;
            alertBox.classList.toggle('d-none', false);
            
            setTimeout(() => {
                window.location.href = '/dashboard';
            }, 800);
        });
    </script>
@endscript
