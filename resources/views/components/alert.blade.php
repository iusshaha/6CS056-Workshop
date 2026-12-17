
@props(['type' => 'success'])

@if(session($type))

    <div @class([
        'px-4 py-3 mb-4 rounded-lg border text-sm font-medium',
        'bg-green-50 text-green-700 border-green-200' => $type === 'success',
        'bg-red-50 text-red-700 border-red-200' => $type === 'error',
        'bg-blue-50 text-blue-700 border-blue-200' => $type === 'info',
        'bg-yellow-50 text-yellow-700 border-yellow-200' => $type === 'warning',
    ])>
        {{ session($type) }}
    </div>

@endif
