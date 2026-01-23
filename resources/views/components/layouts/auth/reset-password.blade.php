<x-layouts.guest>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <flux:input type="email" name="email" required />
        <flux:input type="password" name="password" required />
        <flux:input type="password" name="password_confirmation" required />

        <button class="button-primary w-full mt-4">
            Cambiar contraseña
        </button>
    </form>
</x-layouts.guest>
