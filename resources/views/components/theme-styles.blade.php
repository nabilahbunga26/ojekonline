{{-- resources/views/components/theme-styles.blade.php --}}
<style>
@foreach(['slate', 'gray', 'zinc', 'neutral', 'stone', 'red', 'orange', 'amber', 'yellow', 'lime', 'green', 'emerald', 'teal', 'cyan', 'sky', 'blue', 'indigo', 'violet', 'purple', 'fuchsia', 'pink', 'rose'] as $color)
    /* Base text colors */
    .text-{{ $color }}-600 { @apply text-{{ $color }}-600; }
    
    /* Hover text colors - explicit definition */
    .hover\:text-{{ $color }}-600:hover { @apply text-{{ $color }}-600; }

    /* Other existing styles */
    .bg-{{ $color }}-50 { @apply bg-{{ $color }}-50; }
    .bg-{{ $color }}-100 { @apply bg-{{ $color }}-100; }
    .bg-{{ $color }}-600 { @apply bg-{{ $color }}-600; }
    .bg-{{ $color }}-700 { @apply bg-{{ $color }}-700; }
    .from-{{ $color }}-50 { @apply from-{{ $color }}-50; }
    .to-{{ $color }}-800 { @apply to-{{ $color }}-800; }
    .hover\:bg-{{ $color }}-50:hover { @apply hover:bg-{{ $color }}-50; }
    .hover\:bg-{{ $color }}-700:hover { @apply hover:bg-{{ $color }}-700; }
@endforeach
</style>