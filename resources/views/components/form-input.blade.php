
@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->class([
            'w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
            'border-red-500' => $errors->has($name),
            'border-gray-300' => !$errors->has($name),
        ]) }}
    >

    @error($name)
        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror

</div>
