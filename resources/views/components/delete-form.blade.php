
@props(['action'])

<form action="{{ $action }}"
      method="POST"
      class="inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf

    @method('DELETE')

    <button type="submit"
            class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
        Delete
    </button>

</form>
