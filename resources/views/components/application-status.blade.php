{{-- File: resources/views/components/application-status.blade.php --}}
@props(['status'])

@php
    $statusConfig = [
        'pending' => [
            'label' => 'Dalam Review',
            'class' => 'bg-yellow-100 text-yellow-800'
        ],
        'accepted' => [
            'label' => 'Diterima',
            'class' => 'bg-green-100 text-green-800'
        ],
        'rejected' => [
            'label' => 'Ditolak',
            'class' => 'bg-red-100 text-red-800'
        ]
    ];
    
    $config = $statusConfig[$status] ?? [
        'label' => 'Unknown',
        'class' => 'bg-gray-100 text-gray-800'
    ];
@endphp

<span {{ $attributes->merge(['class' => 'px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . $config['class']]) }}>
    {{ $config['label'] }}
</span>