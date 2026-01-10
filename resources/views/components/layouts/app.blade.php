<x-layouts.app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>

   
    
 <script>
document.addEventListener('DOMContentLoaded', () => {
    // Maneja alertas de sesión
    @if(session('swal'))
        Swal.fire(@json(session('swal')));
    @endif

    // Manejo global de botones de confirmación
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const config = JSON.parse(this.getAttribute('data-confirm'));
            Swal.fire(config).then(result => {
                if(result.isConfirmed){
                    // Si el botón está dentro de un form, enviarlo
                    const form = this.closest('form');
                    if(form) form.submit();
                }
            });
        });
    });
});
</script>


</x-layouts.app.sidebar>
