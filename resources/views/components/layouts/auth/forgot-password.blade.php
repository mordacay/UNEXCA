<x-layouts.guest>
    <form method="POST" action="{{ route('password.email') }}">
    @csrf


        <flux:input
            type="email"
            name="email"
            label="Correo electrónico"
            required
        />

        <button class="button-primary w-full mt-4">
            Enviar enlace de recuperación
        </button>
    </form>
</x-layouts.guest>
