@props(['action'])

<form action="{{ $action }}" method="POST"
      class="inline-form"
      onsubmit="return confirm('Are you sure?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="btn">Delete</button>
</form>