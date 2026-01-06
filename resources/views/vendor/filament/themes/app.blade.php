{{-- resources/views/vendor/filament/themes/app.blade.php --}}

<x-filament::app-layout>
    @vite('resources/css/themes/filament.css')

    {{ $slot }}
</x-filament::app-layout>