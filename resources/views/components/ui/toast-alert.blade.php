@props(['type' => 'success', 'message' => ''])

@php
$config = match($type) {
    'success' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'text' => 'text-green-800', 'icon_color' => 'text-green-500'],
    'error'   => ['bg' => 'bg-red-50',   'border' => 'border-red-200',   'text' => 'text-red-800',   'icon_color' => 'text-red-500'],
    'warning' => ['bg' => 'bg-amber-50', 'border' => 'border-amber-200', 'text' => 'text-amber-800', 'icon_color' => 'text-amber-500'],
    default   => ['bg' => 'bg-blue-50',  'border' => 'border-blue-200',  'text' => 'text-blue-800',  'icon_color' => 'text-blue-500'],
};
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-[-16px]"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    x-init="setTimeout(() => show = false, 4000)"
    class="fixed top-4 right-4 z-50 max-w-sm w-full {{ $config['bg'] }} {{ $config['border'] }} border rounded-2xl shadow-tech-lg p-4 flex items-start gap-3">

    @if($type === 'success')
    <svg class="w-5 h-5 {{ $config['icon_color'] }} flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    @elseif($type === 'error')
    <svg class="w-5 h-5 {{ $config['icon_color'] }} flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
    </svg>
    @else
    <svg class="w-5 h-5 {{ $config['icon_color'] }} flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
    </svg>
    @endif

    <p class="text-sm font-medium {{ $config['text'] }} flex-1">{{ $message }}</p>

    <button @click="show = false" class="flex-shrink-0 {{ $config['icon_color'] }} hover:opacity-70 transition-opacity">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
