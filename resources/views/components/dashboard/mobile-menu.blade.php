@php

$navItems = [
    [
        'label' => 'Dashboard',
        'icon' => 'fas-tachometer-alt',
        'route' => route('dashboard'),
        'active' => request()->routeIs('dashboard'),
    ],
    [
        'icon' => 'fas-clock-rotate-left',
        'label' => 'History',
        'route' => route('dashboard'),
        'active' => request()->routeIs('dashboard.history'),
    ],
    //statistics
    [
        'icon' => 'fas-chart-bar',
        'label' => 'Statistics',
        'route' => route('dashboard'),
        'active' => request()->routeIs('dashboard.statistics'),
    ],
    [
        'icon' => 'fas-cogs',
        'label' => 'Settings',
        'route' => route('dashboard.settings'),
        'active' => request()->routeIs('dashboard.settings'),
    ],
]
@endphp
<div class="h-24" ></div>
<div
    class="flex flex-row justify-between fixed bottom-0 p-6 w-full bg-neutral-800 shadow-neutral-600 shadow-2xl text-center"
>

    @foreach ($navItems as $item)
        <a href="{{ $item['route'] }}" class="{{$item['active'] ? 'text-blue-500' : 'text-white'}}">
            <x-dynamic-component :component="$item['icon']" class="w-6 h-6 block m-auto" />
            {{ $item['label'] }}
        </a>

    @endforeach
</div>
