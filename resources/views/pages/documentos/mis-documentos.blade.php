<x-layouts::app>
    @livewire('pages.mis-documentos')
</x-layouts::app>

@push('scripts')
    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.hook('message.processed', (message, component) => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    </script>
@endpush

@once
    @push('styles')
        <style>
            .pagination {
                display: flex;
                justify-content: center;
                margin-top: 1rem;
            }
        </style>
    @endpush
@endonce
