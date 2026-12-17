
@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<div class="space-y-4">

    <x-form-input
        name="name"
        label="Name"
        :value="$course->name"
    />

    <x-form-textarea
        name="description"
        label="Description"
        :value="$course->description"
    />

    <x-form-input
        name="duration"
        label="Duration (weeks)"
        type="number"
        min="1"
        :value="$course->duration"
    />

    <x-form-input
        name="fee"
        label="Fee"
        type="number"
        step="0.01"
        min="0"
        :value="$course->fee"
    />

    <div class="mb-4">

        <label for="difficulty"
               class="block text-sm font-medium text-gray-700 mb-2">
            Difficulty
        </label>

        <select
            id="difficulty"
            name="difficulty"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

            @foreach(['Easy', 'Medium', 'Hard'] as $level)

                <option value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty) === $level)>
                    {{ $level }}
                </option>

            @endforeach

        </select>

        @error('difficulty')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror

    </div>

    <div class="flex items-center gap-3 mb-4">

        <input type="hidden" name="is_active" value="0">

        <input
            type="checkbox"
            id="is_active"
            name="is_active"
            value="1"
            @checked(old('is_active', $course->is_active))
            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
        >

        <label for="is_active" class="text-sm font-medium text-gray-700">
            Active
        </label>

    </div>

</div>
