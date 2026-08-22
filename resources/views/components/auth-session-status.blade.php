@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-lg bg-green-50 border border-green-200 px-4 py-3 font-medium text-sm text-green-700']) }}>
        {{ $status }}
    </div>
@endif
