@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="rounded-md bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-200">
        Delete
    </button>
</form>
